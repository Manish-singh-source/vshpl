<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\PlayerEditController;
use App\Http\Controllers\CategoryRegistrationController;
use App\Http\Controllers\VehicleServiceController;
use App\Http\Controllers\BusinessDirectoryController;
use App\Http\Controllers\GaneshUtsavController;

Route::prefix('/vshpl')->group(function () {
    // Registration form while open; otherwise players edit their entry by email (config/vshpl.php)
    Route::get('/', [PlayerEditController::class, 'show'])->name('register.form');
    Route::post('/edit/lookup', [PlayerEditController::class, 'lookup'])->middleware('throttle:15,1')->name('player.edit.lookup');
    Route::post('/edit/save', [PlayerEditController::class, 'update'])->name('player.edit.save');
    Route::post('/register', [RegistrationController::class, 'store'])->name('register.registration');

    // Old edit page (wing + flat number only) is turned off: old links and open pages go to /vshpl
    Route::get('/edit-player-details', fn() => redirect()->route('register.form'))->name('edit-player-details');
    Route::post('/edit-registration', fn() => redirect()->route('register.form', [], 303));
    Route::put('/update-user-registration/{id}', fn() => redirect()->route('register.form', [], 303));

    Route::get('/admin', function () {
        $registrations = \App\Models\Registration::all();
        return view('dashboard', compact('registrations'));
    })->name('admin.dashboard');

    Route::get('/vendor-register', function () {
        return view('vendor-register');
    })->name('vendor.register.form');

    Route::get('/admin/export', [RegistrationController::class, 'export'])->name('export.registrations.list');
    Route::put('/update-registration/{id}', [RegistrationController::class, 'update'])->name('update.registration');
    Route::delete('/delete/{id}', [RegistrationController::class, 'destroy'])->name('delete.registration');

    Route::get('/vehicleregistration', function () {
        return view('vehicle-services');
    })->name('vshpl.vehicle.services');
});

// VSHPL Women (vshw) and Kids (vshk) registration, each with its own table
Route::get('/vshw', [CategoryRegistrationController::class, 'womenForm'])->name('register.women.form');
Route::post('/vshw', [CategoryRegistrationController::class, 'storeWomen'])->name('register.women');
Route::get('/vshk', [CategoryRegistrationController::class, 'kidsForm'])->name('register.kids.form');
Route::post('/vshk', [CategoryRegistrationController::class, 'storeKids'])->name('register.kids');

// Admin pages for Women / Kids, opened from the buttons on the VSHPL dashboard
Route::prefix('/vshpl/admin/{category}')->whereIn('category', ['women', 'kids'])->group(function () {
    Route::get('/', [CategoryRegistrationController::class, 'admin'])->name('admin.category');
    Route::get('/export', [CategoryRegistrationController::class, 'export'])->name('admin.category.export');
    Route::put('/{id}', [CategoryRegistrationController::class, 'update'])->whereNumber('id')->name('admin.category.update');
    Route::patch('/{id}/payment', [CategoryRegistrationController::class, 'updatePayment'])->whereNumber('id')->name('admin.category.payment');
    Route::delete('/{id}', [CategoryRegistrationController::class, 'destroy'])->whereNumber('id')->name('admin.category.destroy');
});

Route::get('/cricket', function () {
    $teams = \App\Models\Team::all();
    return view('cricket', compact('teams'));
});
Route::post('/cricket/join', [RegistrationController::class, 'storeTeam'])->name('team.join');
Route::get('/cricket/team-members', [RegistrationController::class, 'getTeamMembers'])->name('team.members');
Route::get('/vehicleregistration', function () {
    return view('vehicle-services');
})->name('vehicle.services');
Route::post('/vehicleregistration', [VehicleServiceController::class, 'store'])->name('vehicle.services.store');
Route::get('/vehicleregistration/data', [VehicleServiceController::class, 'index'])->name('vehicle.services.admin');
Route::delete('/vehicleregistration/{vehicleService}', [VehicleServiceController::class, 'destroy'])->name('vehicle.services.destroy');
Route::get('/vehicleregistration/export', [VehicleServiceController::class, 'export'])->name('export.vehicle.services');

Route::get('/vehicle-services', function () {
    return redirect()->route('vehicle.services');
});
Route::post('/vehicle-services', function () {
    return redirect()->route('vehicle.services');
});
Route::get('/vehicle-services/admin', function () {
    return redirect()->route('vehicle.services.admin');
});
Route::delete('/vehicle-services/{vehicleService}', function ($vehicleService) {
    return redirect()->route('vehicle.services.admin');
});
Route::get('/vehicleregistration/admin', function () {
    return redirect()->route('vehicle.services.admin');
});
Route::get('/', function () {
    return view('home');
});
Route::get('/event', function () {
    return view('event');
})->name('event.page');
Route::get('/navratri-utsav', function () {
    return view('navratri-utsav');
})->name('navratri.utsav');
Route::get('/ganesh-utsav-2026', function () {
    return view('ganpati-booking');
})->name('ganesh.utsav.celebration');
Route::post('/ganesh-utsav-2026', [GaneshUtsavController::class, 'store'])->name('ganesh.utsav.store');
Route::get('/ganesh-utsav-2026/lookup', [GaneshUtsavController::class, 'lookup'])->name('ganesh.utsav.lookup');
Route::get('/ganesh-utsav-2026/data', [GaneshUtsavController::class, 'index'])->name('ganesh.utsav.data');
Route::get('/ganesh-utsav-2026/data/export', [GaneshUtsavController::class, 'export'])->name('ganesh.utsav.export');
Route::patch('/ganesh-utsav-2026/data/{ganeshUtsavRegistration}/accept', [GaneshUtsavController::class, 'accept'])->name('ganesh.utsav.accept');
Route::delete('/ganesh-utsav-2026/data/{ganeshUtsavRegistration}', [GaneshUtsavController::class, 'destroy'])->name('ganesh.utsav.destroy');
Route::get('/holicelebration', function () {
    return view('holicelebration');
})->name('holicelebration.form');
Route::post('/holicelebration', [App\Http\Controllers\HoliCelebrationController::class, 'store'])->name('holicelebration.store');
Route::get('/holicelebration/data', [App\Http\Controllers\HoliCelebrationController::class, 'index'])->name('holicelebration.data');
Route::delete('/holicelebration/{holiCelebration}', [App\Http\Controllers\HoliCelebrationController::class, 'destroy'])->name('holicelebration.destroy');
Route::get('/holicelebration/screenshot/{holiCelebration}', [App\Http\Controllers\HoliCelebrationController::class, 'screenshot'])->name('holicelebration.screenshot');
Route::get('/holicelebration/export', [App\Http\Controllers\HoliCelebrationController::class, 'export'])->name('holicelebration.export');
Route::get('/holicelebration1', function () {
    return view('holicelebration1');
});

Route::get('/test', function () {
    return view('test');
});
Route::get('/cricket/gallery', function () {
    return view('gallery');
});

Route::get('/business-registration', [BusinessDirectoryController::class, 'create'])->name('business-directory.create');
Route::post('/business-registration', [BusinessDirectoryController::class, 'store'])->name('business-directory.store');
Route::get('/business-registration/admin', [BusinessDirectoryController::class, 'admin'])->name('business-directory.admin');
Route::get('/business-registration/{registration}/edit', [BusinessDirectoryController::class, 'edit'])->name('business-directory.edit');
Route::put('/business-registration/{registration}', [BusinessDirectoryController::class, 'update'])->name('business-directory.update');
Route::delete('/business-registration/{registration}', [BusinessDirectoryController::class, 'destroy'])->name('business-directory.destroy');
