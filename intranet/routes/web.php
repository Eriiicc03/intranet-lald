<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AdministratorController,
    DocumentPreController,
    FamilyController,
    MedicController,
    MeetingController,
    PatientController,
    PhotoMeeController,
    PhotoPreController,
    PresentationController,
    PublicationController,
    RequestController,
    ServiceController,
    UserController
};

// La página de inicio lleva directamente al panel de administración
Route::redirect('/', '/admin/administrators')->name('app');

// Todas las rutas del panel de administrador empiezan por /admin
// (por ejemplo /admin/meetings). Los nombres de las rutas no cambian:
// route('meetings.index') sigue funcionando igual en las vistas.
// Así, cuando se haga la parte del usuario, sus rutas no chocarán con estas.
Route::prefix('admin')->group(function () {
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
