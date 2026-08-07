<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Database;
use Talentia\Mailer;
use Talentia\Models\User;
use Talentia\Validator;

final class AuthController
{
    public function showRegister(): void
    {
        if (Auth::check()) redirect('/');
        view('auth/register', ['title' => 'Sign up', 'errors' => Validator::errors()]);
    }

    public function register(): void
    {
        Csrf::verify();
        $v = (new Validator($_POST))
            ->required('name','Name')->max('name', 120, 'Name')
            ->required('email','Email')->email('email','Email')
            ->required('password','Password')->min('password', 8, 'Password')->max('password', 200, 'Password')
            ->required('password_confirm','Confirm password')
            ->in('role', ['athlete','scout'], 'Role')
            ->max('phone', 40, 'Phone')
            ->max('location', 120, 'Location')
            ->max('position', 80, 'Position')
            ->max('club', 120, 'Club')
            ->max('organization', 120, 'Organisation')
            ->max('website', 190, 'Website')
            ->max('bio', 2000, 'Bio')
            ->max('achievements', 4000, 'Achievements');

        if (($_POST['password'] ?? '') !== ($_POST['password_confirm'] ?? '')) {
            $v->errors['password_confirm'] = 'Passwords do not match.';
        }
        if (empty($_POST['terms'])) {
            $v->errors['terms'] = 'You must accept the terms.';
        }
        if (User::findByEmail((string)($_POST['email'] ?? ''))) {
            $v->errors['email'] = 'That email is already registered.';
        }
        if (!$v->ok()) { $v->stash(); redirect('/register'); }

        $hash = password_hash($v->data['password'], PASSWORD_DEFAULT);
        $id   = User::create($v->data['name'], $v->data['email'], $hash, $v->data['role']);

        // Persist extra profile data captured during signup
        $isAthlete = $v->data['role'] === 'athlete';
        $fields = [
            'phone'        => trim((string)($_POST['phone'] ?? '')) ?: null,
            'location'     => trim((string)($_POST['location'] ?? '')) ?: null,
            'sport_id'     => !empty($_POST['sport_id']) ? (int)$_POST['sport_id'] : null,
            'bio'          => trim((string)($_POST['bio'] ?? '')) ?: null,
        ];
        if ($isAthlete) {
            $fields['dob']          = trim((string)($_POST['dob'] ?? '')) ?: null;
            $fields['achievements'] = trim((string)($_POST['achievements'] ?? '')) ?: null;
        }
        User::updateProfile($id, $fields);

        // Extra columns (position/club/etc) — store in profiles.extra JSON if column exists
        $extra = array_filter([
            'position'         => trim((string)($_POST['position'] ?? '')),
            'club'             => trim((string)($_POST['club'] ?? '')),
            'organization'     => trim((string)($_POST['organization'] ?? '')),
            'website'          => trim((string)($_POST['website'] ?? '')),
            'height_cm'        => trim((string)($_POST['height_cm'] ?? '')),
            'weight_kg'        => trim((string)($_POST['weight_kg'] ?? '')),
            'dominant'         => trim((string)($_POST['dominant'] ?? '')),
            'years_experience' => trim((string)($_POST['years_experience'] ?? '')),
        ], fn($x) => $x !== '');
        if ($extra) {
            try {
                Database::query('UPDATE profiles SET extra = ? WHERE user_id = ?', [json_encode($extra, JSON_UNESCAPED_UNICODE), $id]);
            } catch (\Throwable $e) { /* column may not exist on older schema; ignore */ }
        }

        Mailer::send($v->data['email'], 'Welcome to Talentia',
            "Hi {$v->data['name']},\n\nWelcome to Talentia — your talent journey starts now.");

        Auth::login(['id'=>$id, 'name'=>$v->data['name'], 'email'=>$v->data['email'], 'role'=>$v->data['role']], true);
        flash('success', 'Account created. Add an avatar and finish your profile to stand out.');
        redirect('/me/edit');
    }

    public function showLogin(): void
    {
        if (Auth::check()) redirect('/');
        view('auth/login', ['title' => 'Log in', 'errors' => Validator::errors()]);
    }

    public function login(): void
    {
        Csrf::verify();
        $v = (new Validator($_POST))
            ->required('email','Email')->email('email','Email')
            ->required('password','Password');
        if (!$v->ok()) { $v->stash(); redirect('/login'); }

        $user = User::findByEmail($v->data['email']);
        if (!$user || !password_verify((string)$_POST['password'], $user['password_hash'])) {
            $_SESSION['__errors'] = ['email' => 'Invalid email or password.'];
            $_SESSION['__old']    = ['email' => $v->data['email']];
            redirect('/login');
        }
        if ((int)$user['is_banned'] === 1) {
            $_SESSION['__errors'] = ['email' => 'This account has been suspended.'];
            redirect('/login');
        }
        Auth::login($user, !empty($_POST['remember']));
        flash('success', 'Welcome back, ' . $user['name'] . '!');
        redirect($user['role'] === 'admin' ? '/admin' : '/');
    }

    public function logout(): void
    {
        Csrf::verify();
        Auth::logout();
        redirect('/login');
    }
}
