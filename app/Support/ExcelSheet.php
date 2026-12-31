<?php

namespace App\Support;

use DateTimeInterface;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

/**
 * Writes one Excel sheet (.xlsx) with pictures inside its cells, which a CSV file cannot hold.
 * A cell is text, a number, a date, null, ['link' => url] or ['photo' => path inside public/, or null].
 */
class ExcelSheet
{
    private const PHOTO = 90; // pixels: the largest side of a picture in its cell

    private const ROW = 100; // pixels

    private const PIXEL = 9525; // Excel measures pictures in EMU

    private const MAX_PIXELS = 50_000_000; // larger pictures could use up the server's memory, so they become a link

    private const NS = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    private array $sheetLinks = [];

    private array $pictures = [];

    /** @param array<string, int> $columns heading => width in characters */
    public static function download(string $fileName, string $name, array $columns, iterable $rows): BinaryFileResponse
    {
        return response()->download(self::make($name, $columns, $rows), $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'no-store',
        ])->deleteFileAfterSend();
    }

    /** The path of a new temporary file. */
    private static function make(string $name, array $columns, iterable $rows): string
    {
        return (new self)->build($name, $columns, $rows);
    }

    private function build(string $name, array $columns, iterable $rows): string
    {
        $file = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive;
        if ($zip->open($file, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('The Excel file could not be created.');
        }

        $cols = '';
        foreach (array_values($columns) as $i => $width) {
            $cols .= sprintf('<col min="%1$d" max="%1$d" width="%2$d" customWidth="1"/>', $i + 1, $width);
        }
        $data = '<row r="1" ht="24" customHeight="1">';
        foreach (array_keys($columns) as $i => $heading) {
            $data .= $this->text($this->cell($i, 1), $heading, 1);
        }
        $data .= '</row>';

        $line = 1;
        foreach ($rows as $row) {
            $line++;
            $data .= sprintf('<row r="%d" ht="%d" customHeight="1">', $line, self::ROW * 0.75);
            foreach (array_values($row) as $i => $value) {
                $data .= $this->value($zip, $i, $line, $value, array_values($columns)[$i]);
            }
            $data .= '</row>';
        }

        $links = '';
        $sheetRels = '';
        foreach ($this->sheetLinks as $i => [$cell, $url]) {
            $links .= sprintf('<hyperlink ref="%s" r:id="rId%d"/>', $cell, $i + 1);
            $sheetRels .= $this->rel('rId' . ($i + 1), 'hyperlink', $url, true);
        }
        $last = $this->cell(count($columns) - 1, $line);
        $main = 'xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="' . self::NS . '"';

        $zip->addFromString('[Content_Types].xml', $this->xml('<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Default Extension="jpg" ContentType="image/jpeg"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . ($this->pictures ? '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>' : '') . '</Types>'));
        $zip->addFromString('_rels/.rels', $this->rels($this->rel('rId1', 'officeDocument', 'xl/workbook.xml')));
        $zip->addFromString('xl/workbook.xml', $this->xml("<workbook $main><sheets><sheet name=\"{$this->escape($name)}\" sheetId=\"1\" r:id=\"rId1\"/></sheets></workbook>"));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->rels($this->rel('rId1', 'worksheet', 'worksheets/sheet1.xml') . $this->rel('rId2', 'styles', 'styles.xml')));
        $zip->addFromString('xl/styles.xml', $this->xml($this->styles()));
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->xml("<worksheet $main>"
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . "<cols>$cols</cols><sheetData>$data</sheetData><autoFilter ref=\"A1:$last\"/>"
            . ($links ? "<hyperlinks>$links</hyperlinks>" : '') . ($this->pictures ? '<drawing r:id="rIdPhotos"/>' : '') . '</worksheet>'));
        $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels', $this->rels($sheetRels . ($this->pictures ? $this->rel('rIdPhotos', 'drawing', '../drawings/drawing1.xml') : '')));

        if ($this->pictures) {
            $zip->addFromString('xl/drawings/drawing1.xml', $this->xml('<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="' . self::NS . '">'
                . implode('', array_column($this->pictures, 'xml')) . '</xdr:wsDr>'));
            $zip->addFromString('xl/drawings/_rels/drawing1.xml.rels', $this->rels(implode('', array_column($this->pictures, 'rels'))));
        }
        $zip->close();

        return $file;
    }

    private function value(ZipArchive $zip, int $column, int $line, mixed $value, int $width): string
    {
        $cell = $this->cell($column, $line);

        if (is_array($value) && array_key_exists('photo', $value)) {
            if (! $value['photo']) {
                return $this->text($cell, 'No photo', 4);
            }
            $url = asset($value['photo']);
            if ($jpeg = $this->thumbnail(public_path($value['photo']))) {
                $this->place($zip, $column, $line, $width, $jpeg, $url);

                return "<c r=\"$cell\" s=\"4\"/>";
            }
            if (! is_file(public_path($value['photo']))) {
                return $this->text($cell, 'Photo file missing', 4);
            }
            $value = ['link' => $url]; // a kind of picture Excel cannot show, such as SVG
        }
        if (is_array($value)) {
            $this->sheetLinks[] = [$cell, $value['link']];

            return $this->text($cell, $value['link'], 3);
        }
        if ($value instanceof DateTimeInterface) {
            $days = intdiv(gmmktime(0, 0, 0, (int) $value->format('n'), (int) $value->format('j'), (int) $value->format('Y')), 86400) + 25569;

            return "<c r=\"$cell\" s=\"2\"><v>$days</v></c>";
        }

        return is_int($value) || is_float($value) ? "<c r=\"$cell\" s=\"5\"><v>$value</v></c>" : $this->text($cell, (string) $value, 5);
    }

    /** Puts the picture in the middle of its cell. It moves and hides with the row, and a click opens the full photo. */
    private function place(ZipArchive $zip, int $column, int $line, int $width, array $jpeg, string $url): void
    {
        [$content, $w, $h] = $jpeg;
        $n = count($this->pictures) + 1;
        $zip->addFromString("xl/media/photo$n.jpg", $content);
        $scale = self::PHOTO / max($w, $h);
        [$w, $h] = [max(1, (int) round($w * $scale)), max(1, (int) round($h * $scale))];
        $x = intdiv($width * 7 + 5 - $w, 2);
        $y = intdiv(self::ROW - $h, 2);
        $corner = fn (string $tag, int $x, int $y) => sprintf('<xdr:%1$s><xdr:col>%2$d</xdr:col><xdr:colOff>%3$d</xdr:colOff><xdr:row>%4$d</xdr:row><xdr:rowOff>%5$d</xdr:rowOff></xdr:%1$s>',
            $tag, $column, $x * self::PIXEL, $line - 1, $y * self::PIXEL);

        $this->pictures[] = [
            'xml' => '<xdr:twoCellAnchor editAs="twoCell">' . $corner('from', $x, $y) . $corner('to', $x + $w, $y + $h)
                . "<xdr:pic><xdr:nvPicPr><xdr:cNvPr id=\"$n\" name=\"Photo $n\"><a:hlinkClick r:id=\"link$n\"/></xdr:cNvPr><xdr:cNvPicPr><a:picLocks noChangeAspect=\"1\"/></xdr:cNvPicPr></xdr:nvPicPr>"
                . "<xdr:blipFill><a:blip r:embed=\"photo$n\"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill>"
                . sprintf('<xdr:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="%d" cy="%d"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr></xdr:pic><xdr:clientData/></xdr:twoCellAnchor>', $w * self::PIXEL, $h * self::PIXEL),
            'rels' => $this->rel("photo$n", 'image', "../media/photo$n.jpg") . $this->rel("link$n", 'hyperlink', $url, true),
        ];
    }

    /** A small, sharp copy, so the file stays light. @return array{string, int, int}|null */
    private function thumbnail(string $file): ?array
    {
        $size = is_file($file) ? @getimagesize($file) : false;
        if (! $size || $size[0] * $size[1] > self::MAX_PIXELS || ! $image = @imagecreatefromstring(file_get_contents($file))) {
            return null;
        }
        $scale = min(1, self::PHOTO * 3 / max($size[0], $size[1]));
        [$w, $h] = [max(1, (int) round($size[0] * $scale)), max(1, (int) round($size[1] * $scale))];
        $small = imagecreatetruecolor($w, $h);
        imagefill($small, 0, 0, imagecolorallocate($small, 255, 255, 255)); // see-through parts become white
        imagecopyresampled($small, $image, 0, 0, 0, 0, $w, $h, $size[0], $size[1]);
        unset($image);

        // Phones save the photo sideways with a note on how to turn it
        $turn = $size[2] === IMAGETYPE_JPEG && function_exists('exif_read_data') ? (@exif_read_data($file)['Orientation'] ?? 1) : 1;
        if ($angle = [3 => 180, 6 => 270, 8 => 90][$turn] ?? 0) {
            $small = imagerotate($small, $angle, 0);
        }
        ob_start();
        imagejpeg($small, null, 85);

        return [ob_get_clean(), imagesx($small), imagesy($small)];
    }

    /** Cell styles: 0 default, 1 heading, 2 date, 3 link, 4 centred, 5 normal. */
    private function styles(): string
    {
        $style = fn (int $format, int $font, int $fill, string $align) => "<xf numFmtId=\"$format\" fontId=\"$font\" fillId=\"$fill\" borderId=\"0\" xfId=\"0\" applyNumberFormat=\"1\" applyFont=\"1\" applyFill=\"1\" applyAlignment=\"1\"><alignment $align/></xf>";

        return '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="1"><numFmt numFmtId="164" formatCode="dd\ mmm\ yyyy"/></numFmts>'
            . '<fonts count="3"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font><font><u/><sz val="11"/><color rgb="FF0563C1"/><name val="Calibri"/></font></fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF1F3864"/></patternFill></fill></fills>'
            . '<borders count="1"><border/></borders><cellStyleXfs count="1"><xf/></cellStyleXfs><cellXfs count="6"><xf xfId="0"/>'
            . $style(0, 1, 2, 'vertical="center"') . $style(164, 0, 0, 'horizontal="left" vertical="center"') . $style(0, 2, 0, 'vertical="center" wrapText="1"')
            . $style(0, 0, 0, 'horizontal="center" vertical="center"') . $style(0, 0, 0, 'horizontal="left" vertical="center" wrapText="1"') . '</cellXfs></styleSheet>';
    }

    private function text(string $cell, string $text, int $style): string
    {
        return $text === '' ? "<c r=\"$cell\" s=\"$style\"/>" : "<c r=\"$cell\" s=\"$style\" t=\"inlineStr\"><is><t xml:space=\"preserve\">{$this->escape($text)}</t></is></c>";
    }

    private function cell(int $column, int $line): string
    {
        return ($column > 25 ? chr(64 + intdiv($column, 26)) : '') . chr(65 + $column % 26) . $line;
    }

    private function rel(string $id, string $type, string $target, bool $outside = false): string
    {
        return "<Relationship Id=\"$id\" Type=\"" . self::NS . "/$type\" Target=\"{$this->escape($target)}\"" . ($outside ? ' TargetMode="External"' : '') . '/>';
    }

    private function rels(string $rels): string
    {
        return $this->xml("<Relationships xmlns=\"http://schemas.openxmlformats.org/package/2006/relationships\">$rels</Relationships>");
    }

    private function xml(string $body): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n" . $body;
    }

    /** Characters that XML does not allow would make Excel refuse the whole file. */
    private function escape(string $text): string
    {
        return htmlspecialchars(preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', mb_scrub($text)), ENT_XML1 | ENT_QUOTES);
    }
}
