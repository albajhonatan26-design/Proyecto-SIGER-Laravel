<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Google\Client as GoogleClient;
use Google\Service\Oauth2 as GoogleServiceOauth2;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequirementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (Acceso para cualquier usuario)
|--------------------------------------------------------------------------
*/

// Página principal de bienvenida
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Vista de inicio de sesión (Login)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Vista de registro de usuario
Route::get('/register', function () {
    return view('auth.register');
})->name('register');


/*
|--------------------------------------------------------------------------
| Rutas Autenticadas (Requieren inicio de sesión)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Vinculación y desvinculación de cuenta Gmail por usuario
    Route::get('/gmail/auth', function () {
        $client = new GoogleClient();
        $client->setClientId(config('services.gmail.client_id', env('GMAIL_CLIENT_ID')));
        $client->setClientSecret(config('services.gmail.client_secret', env('GMAIL_CLIENT_SECRET')));
        $client->setRedirectUri(url('/gmail/callback'));
        $client->addScope('https://www.googleapis.com/auth/gmail.readonly');
        $client->addScope('https://www.googleapis.com/auth/userinfo.email');
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        return redirect()->away($client->createAuthUrl());
    })->name('gmail.auth');

    Route::get('/gmail/callback', function (Request $request) {
        if ($request->has('error')) {
            return redirect()->route('requirements.create')
                ->with('error', 'No se pudo vincular la cuenta de Gmail.');
        }

        $client = new GoogleClient();
        $client->setClientId(config('services.gmail.client_id', env('GMAIL_CLIENT_ID')));
        $client->setClientSecret(config('services.gmail.client_secret', env('GMAIL_CLIENT_SECRET')));
        $client->setRedirectUri(url('/gmail/callback'));

        $token = $client->fetchAccessTokenWithAuthCode($request->get('code'));

        if (isset($token['error'])) {
            return redirect()->route('requirements.create')
                ->with('error', 'Error al obtener las credenciales de Google.');
        }

        $client->setAccessToken($token);
        $oauth2 = new GoogleServiceOauth2($client);
        $googleUser = $oauth2->userinfo->get();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->gmail_email = $googleUser->email;

        if (!empty($token['refresh_token'])) {
            $user->gmail_refresh_token = $token['refresh_token'];
        }

        $user->save();

        return redirect()->route('requirements.create')
            ->with('success', 'Cuenta de Gmail (' . $googleUser->email . ') vinculada correctamente.');
    })->name('gmail.callback');

    Route::post('/gmail/disconnect', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update([
            'gmail_email' => null,
            'gmail_refresh_token' => null,
        ]);

        return redirect()->route('requirements.create')
            ->with('success', 'Cuenta de Gmail desvinculada.');
    })->name('gmail.disconnect');

    // Panel principal de control (Dashboard general / Auxiliar Operativo)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Alias para redirigir la URL /requirements/list al historial
    Route::get('/requirements/list', [RequirementController::class, 'history'])->name('requirements.index');

    // Gestión del perfil del usuario autenticado
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Ruta para procesar la descarga de archivos adjuntos
    Route::get('/adjuntos/download/{filename}', function ($filename) {
        $cleanName = basename(rawurldecode($filename));

        $candidates = [
            storage_path('app/public/adjuntos/' . $cleanName),
            public_path('storage/adjuntos/' . $cleanName),
            storage_path('app/public/' . $cleanName),
            public_path('storage/' . $cleanName),
            storage_path('app/adjuntos/' . $cleanName),
        ];

        foreach ($candidates as $path) {
            if (file_exists($path)) {
                return response()->download($path);
            }
        }

        abort(404, 'El archivo adjunto no existe en la carpeta del servidor.');
    })->name('adjuntos.download');

    /*
    |--------------------------------------------------------------------------
    | 1. Rutas para Auxiliar Operativo (Registra y consulta requerimientos)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['can:is-auxiliar-operativo'])->group(function () {
        Route::get('/auxiliar-operativo/history', [RequirementController::class, 'history'])->name('auxiliar.requirements.history');
        Route::get('/requirements/create', [RequirementController::class, 'create'])->name('requirements.create');
        Route::post('/requirements', [RequirementController::class, 'store'])->name('requirements.store');
    });

    /*
    |--------------------------------------------------------------------------
    | 2. Rutas para Desarrolladores
    |--------------------------------------------------------------------------
    */
    Route::middleware(['can:is-developer'])->group(function () {
        Route::get('/developer/assigned', [RequirementController::class, 'assignedIndex'])->name('requirements.assigned');
        Route::get('/developer/history', [RequirementController::class, 'historyIndex'])->name('developer.requirements.history');
        Route::put('/desarrollorequerimiento/{id}', [RequirementController::class, 'updateStatus'])->name('desarrollorequerimiento.update');

        Route::get('/desarrollorequerimiento/{id}', function () {
            return redirect()->route('requirements.assigned');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | 3. Rutas para Líderes de Proyecto / Gestionadores
    |--------------------------------------------------------------------------
    */
    Route::middleware(['can:is-leader'])->group(function () {
        Route::get('/manage/requirements', [RequirementController::class, 'manageIndex'])->name('requirements.manage');
        Route::post('/requirements/{id}/assign', [RequirementController::class, 'assignDeveloper'])->name('requirements.assign');
        Route::get('/requirements-history', [RequirementController::class, 'leaderHistoryIndex'])->name('leader.requirements.history');
    });

    /*
    |--------------------------------------------------------------------------
    | 4. Rutas para Administradores
    |--------------------------------------------------------------------------
    */
    Route::middleware(['can:is-admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/requirements', [AdminController::class, 'allRequirements'])->name('admin.requirements.index');
        Route::resource('users', UserController::class);
    });

});

// Autenticación de Laravel Breeze / Fortify
require __DIR__ . '/auth.php';