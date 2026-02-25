<?php

declare(strict_types=1);

use Hexa\Core\Route;
use Hexa\App\Controllers\AuthController;
use Hexa\App\Controllers\TaskController;

// ============================================================
// Hexa Framework — Web Routes
//
// All HTTP routes are defined here.
//
// Conventions:
//   Route::get|post|put|patch|delete($path, $callback, $middlewares, $name)
//   Route::resource($path, $controller, $middlewares)
//     → auto-registers 7 RESTful routes with names:
//       {base}.index | .create | .store | .show | .edit | .update | .destroy
//
// Named routes let you generate URLs in controllers and views:
//   route('tasks.index')              → /tasks
//   route('tasks.show', ['id' => 5]) → /tasks/5
//
// Middleware aliases (defined in app/Http/Kernel.php):
//   'auth'  — redirect to /login if not authenticated
//   'guest' — redirect to /dashboard if already authenticated
//   'admin' — abort 403 if user is not an admin (requires 'auth' first)
// ============================================================

// ------------------------------------------------------------------
// Public
// ------------------------------------------------------------------

Route::get('/', static fn (): string => view('welcome'));

// ------------------------------------------------------------------
// Authentication
// ------------------------------------------------------------------

Route::get('/login',     [AuthController::class, 'showLogin'],    ['guest'], 'auth.login');
Route::post('/login',    [AuthController::class, 'login'],        ['guest'], 'auth.login.submit');
Route::get('/register',  [AuthController::class, 'showRegister'], ['guest'], 'auth.register');
Route::post('/register', [AuthController::class, 'register'],     ['guest'], 'auth.register.submit');
Route::post('/logout',   [AuthController::class, 'logout'],       ['auth'],  'auth.logout');

// ------------------------------------------------------------------
// Tasks — example resource (remove when starting your own project)
// ------------------------------------------------------------------

Route::resource('/tasks', TaskController::class, ['auth']);
