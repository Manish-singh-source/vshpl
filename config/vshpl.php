<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Men's registration form (/vshpl)
    |--------------------------------------------------------------------------
    |
    | false: /vshpl accepts no new entries. It asks registered players for their
    |        email and lets them edit their own details.
    | true:  /vshpl shows the original registration form (index.blade.php) again.
    |
    | This is a switch, not a count, so deleting an entry in the admin panel does
    | not reopen the form by accident.
    |
    */

    'registration_open' => env('VSHPL_REGISTRATION_OPEN', false),

];
