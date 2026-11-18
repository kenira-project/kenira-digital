<?php

use App\Http\Controllers\ManageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\InvitationController as AdminInvitationController;
use App\Http\Controllers\Admin\RsvpController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\GuestRsvpController;
use App\Http\Controllers\InvitationController;
use App\Support\DemoInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use App\Http\Controllers\TrialController;

Route::view('/', 'landing');

/* Demo template dengan data contoh: /demo/melati */
Route::get('/demo/{slug}', function (Request $request, string $slug) {
    abort_unless(view()->exists('templates.' . $slug), 404);

    $to = $request->query('to');
    $to = is_string($to) ? trim(strip_tags($to)) : '';

    $guest = $to !== ''
        ? Str::limit(Str::title(str_replace(['-', '_'], ' ', $to)), 60, '')
        : 'Tamu Undangan';

    return view('templates.' . $slug, [
        'inv'   => DemoInvitation::melati(),
        'guest' => $guest,
    ]);
})->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*');

/* Coba buat undangan dari landing page */
Route::get('/coba/{slug}', [TrialController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('coba.show');
Route::post('/coba-pratinjau', [TrialController::class, 'preview'])
    ->middleware('throttle:90,1')
    ->name('coba.preview');

/* Undangan pembeli: /u/andi-sinta?to=pak-budi */
Route::get('/u/{code}', [InvitationController::class, 'show'])
    ->where('code', '[a-z0-9]+(?:-[a-z0-9]+)*');

/* Tamu mengirim RSVP/ucapan (dibatasi 8 kali per menit per pengunjung) */
Route::post('/u/{code}/rsvp', [GuestRsvpController::class, 'store'])
    ->where('code', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->middleware('throttle:8,1')
    ->name('invitation.rsvp');
    /* Halaman kelola pembeli (tautan rahasia, tanpa login) */
Route::prefix('kelola/{token}')
    ->where(['token' => '[A-Za-z0-9]{40}'])
    ->middleware('throttle:60,1')
    ->group(function () {
        Route::get('/', [ManageController::class, 'show'])->name('manage.show');
        Route::post('tamu', [ManageController::class, 'storeGuest'])->name('manage.guests.store');
        Route::delete('tamu/{guest}', [ManageController::class, 'destroyGuest'])
            ->whereNumber('guest')
            ->name('manage.guests.destroy');
                    Route::get('contoh', [ManageController::class, 'sample'])->name('manage.sample');
        Route::get('ekspor', [ManageController::class, 'export'])->name('manage.export');
        Route::post('impor', [ManageController::class, 'import'])
            ->middleware('throttle:10,1')
            ->name('manage.import');
    });


Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('admin.login');
        Route::post('login', [AuthController::class, 'login']);
    });

    Route::middleware('auth')->group(function () {
        Route::view('/', 'admin.dashboard')->name('admin.dashboard');
        Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');

        Route::get('pengaturan', [SettingController::class, 'edit'])->name('admin.settings');
        Route::put('pengaturan', [SettingController::class, 'update'])->name('admin.settings.update');

        Route::get('kategori', [CategoryController::class, 'index'])->name('admin.categories');
        Route::post('kategori', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::put('kategori/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('kategori/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
        Route::patch('kategori/{category}/geser/{arah}', [CategoryController::class, 'move'])
            ->where('arah', 'naik|turun')
            ->name('admin.categories.move');

        Route::get('template', [TemplateController::class, 'index'])->name('admin.templates');
        Route::get('template/baru', [TemplateController::class, 'create'])->name('admin.templates.create');
        Route::post('template', [TemplateController::class, 'store'])->name('admin.templates.store');
        Route::get('template/{template}/ubah', [TemplateController::class, 'edit'])->name('admin.templates.edit');
        Route::put('template/{template}', [TemplateController::class, 'update'])->name('admin.templates.update');
        Route::delete('template/{template}', [TemplateController::class, 'destroy'])->name('admin.templates.destroy');
        Route::patch('template/{template}/tampil', [TemplateController::class, 'toggle'])->name('admin.templates.toggle');
        Route::patch('template/{template}/geser/{arah}', [TemplateController::class, 'move'])
            ->where('arah', 'naik|turun')
            ->name('admin.templates.move');

        Route::get('undangan', [AdminInvitationController::class, 'index'])->name('admin.invitations');
        Route::get('undangan/baru', [AdminInvitationController::class, 'create'])->name('admin.invitations.create');
        Route::post('undangan', [AdminInvitationController::class, 'store'])->name('admin.invitations.store');
        Route::post('invitations/preview/{invitation?}', [\App\Http\Controllers\Admin\InvitationController::class, 'preview'])->name('admin.invitations.preview');
        Route::post('invitations/preview-video', [AdminInvitationController::class, 'previewVideo'])->name('admin.invitations.preview_video');
        Route::get('undangan/{invitation}/ubah', [AdminInvitationController::class, 'edit'])->name('admin.invitations.edit');
        Route::put('undangan/{invitation}', [AdminInvitationController::class, 'update'])->name('admin.invitations.update');
        Route::delete('undangan/{invitation}', [AdminInvitationController::class, 'destroy'])->name('admin.invitations.destroy');

        Route::get('undangan/{invitation}/rsvp', [RsvpController::class, 'index'])->name('admin.rsvps');
        Route::patch('rsvp/{rsvp}/tampil', [RsvpController::class, 'toggle'])->name('admin.rsvps.toggle');
        Route::delete('rsvp/{rsvp}', [RsvpController::class, 'destroy'])->name('admin.rsvps.destroy');
    });
});