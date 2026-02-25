<?php

declare(strict_types=1);

namespace Hexa\App\Controllers;

use Hexa\Core\Controller;
use Hexa\Core\Request;
use Hexa\App\Models\User;

/**
 * AuthController — handles user registration, login, and logout.
 *
 * Routes (register in routes/web.php):
 *   GET  /login     → showLogin()
 *   POST /login     → login()      ['guest']
 *   GET  /register  → showRegister()
 *   POST /register  → register()   ['guest']
 *   POST /logout    → logout()     ['auth']
 */
class AuthController extends Controller
{
    private User $user;

    public function __construct()
    {
        parent::__construct();
        $this->user = new User();
    }

    // -----------------------------------------------------------------------
    // Views
    // -----------------------------------------------------------------------

    /** Render the login form. */
    public function showLogin(): string
    {
        return $this->render('auth.login');
    }

    /** Render the registration form. */
    public function showRegister(): string
    {
        return $this->render('auth.register');
    }

    // -----------------------------------------------------------------------
    // Actions
    // -----------------------------------------------------------------------

    /** Validate credentials and start a session. */
    public function login(Request $request): never
    {
        $data = $this->validate($request, [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = $this->user->findByEmail($data['email']);

        if (!$user || !$this->user->verifyPassword($data['password'], $user->password)) {
            $this->session->setFlash('error', 'These credentials do not match our records.');
            $this->back();
        }

        $this->session->set('user', [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role ?? 'user',
        ]);

        $this->redirect('/dashboard');
    }

    /** Validate input, create account, and log in immediately. */
    public function register(Request $request): never
    {
        $data = $this->validate($request, [
            'name'                  => 'required|min:2|max:100',
            'email'                 => 'required|email',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        $exists = $this->user->findByEmail($data['email']);

        if ($exists) {
            $this->session->setFlash('error', 'An account with that email already exists.');
            $this->back();
        }

        $id = $this->user->createUser($data);

        $this->session->set('user', [
            'id'    => $id,
            'name'  => $data['name'],
            'email' => $data['email'],
            'role'  => 'user',
        ]);

        $this->redirectWith('/dashboard', 'success', 'Welcome to Hexa! Your account has been created.');
    }

    /** Destroy the session and redirect to the login page. */
    public function logout(): never
    {
        $this->session->destroy();
        $this->redirect('/login');
    }
}
