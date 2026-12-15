<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AdministratorController,
    AuthController,
    FamilyAreaController,
    MedicAreaController,
    DocumentPreController,
    FamilyController,
    MedicController,
    MeetingController,
    PasswordResetController,
    PatientController,
    PhotoMeeController,
    PhotoPreController,
    PresentationController,
    ProfileController,
    PublicationController,
    RequestController,
    ServiceController,
    UserController
};

// La página de inicio manda a cada uno a su parte según quién haya iniciado sesión
Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('administrators.index');
    }

    if (Auth::check()) {
        return Auth::user()->role === 'medic'
            ? redirect()->route('medic.publications')
            : redirect()->route('family.meetings');
    }

    // Sin sesión: al formulario de login
    return redirect()->route('login');
})->name('app');

// ---------- LOGIN ----------
// 'guest:web,admin' = solo si NO has iniciado sesión (si ya estás dentro te manda a tu inicio)
Route::middleware('guest:web,admin')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    // throttle:5,1 = máximo 5 intentos por minuto, para frenar a quien pruebe contraseñas
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    // Recuperar la contraseña por correo
    Route::get('forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// ---------- PANEL DE ADMINISTRADOR ----------
// Todas las rutas del panel de administrador empiezan por /admin
// (por ejemplo /admin/meetings). Los nombres de las rutas no cambian:
// route('meetings.index') sigue funcionando igual en las vistas.
// 'auth:admin' = solo entra quien ha iniciado sesión como administrador.
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    //Activar o desactivar un usuario (médico o familia)
    Route::patch('users/{user}/active', [UserController::class, 'toggleActive'])->name('users.active');
    Route::resource('administrators', AdministratorController::class);
    Route::resource('medics', MedicController::class);
    Route::resource('families', FamilyController::class);
    Route::resource('patients', PatientController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('meetings', MeetingController::class);
    Route::resource('presentations', PresentationController::class);
    //Enviar por correo publicaciones a los médicos marcados
    Route::post('publications/send', [PublicationController::class, 'send'])->name('publications.send');
    Route::resource('publications', PublicationController::class);
    //Anidado a meetings
    Route::resource('meetings.photos', PhotoMeeController::class)
        ->shallow()
        ->only(['index', 'store', 'destroy']);
    //Anidado a presentations (sin shallow para no chocar con photos.destroy de meetings)
    Route::resource('presentations.photos', PhotoPreController::class)
        ->only(['index', 'store', 'destroy']);
    //Documentos de una presentation (PDF, acta, orden del día...)
    Route::resource('presentations.documents', DocumentPreController::class)
        ->only(['index', 'store', 'destroy']);
    Route::resource('requests', RequestController::class);
});

// ---------- PARTE DEL MÉDICO ----------
// 'role:medic' = es médico y está activo, o es administrador (ver CheckRole)
Route::prefix('medic')->name('medic.')->middleware('role:medic')->group(function () {
    Route::get('publications', [MedicAreaController::class, 'publications'])->name('publications');
    Route::get('committee', [MedicAreaController::class, 'committee'])->name('committee');
    Route::get('profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ---------- PARTE DE LA FAMILIA ----------
Route::prefix('family')->name('family.')->middleware('role:family')->group(function () {
    Route::get('requests', [FamilyAreaController::class, 'requests'])->name('requests');
    Route::post('requests', [FamilyAreaController::class, 'storeRequest'])->name('requests.store');
    Route::get('meetings', [FamilyAreaController::class, 'meetings'])->name('meetings');
    Route::get('profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
});
