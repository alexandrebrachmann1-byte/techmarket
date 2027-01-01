<?php

declare(strict_types=1);

use App\Middleware\AuthMiddleware;
use App\Middleware\LoggingMiddleware;

/**
 * Routes HTML uniquement. CSRF auto sur POST (voir Core\Router).
 *
 * @return list<array{0: string, 1: string, 2: string, 3?: array{middleware?: list<class-string>}}>
 */
return [
    ['GET', '/', 'App\\Web\\Controllers\\AuthController#home', ['middleware' => [LoggingMiddleware::class]]],

    ['GET', '/login', 'App\\Web\\Controllers\\AuthController#showLogin'],
    ['POST', '/login', 'App\\Web\\Controllers\\AuthController#login'],
    ['GET', '/register', 'App\\Web\\Controllers\\AuthController#showRegister'],
    ['POST', '/register', 'App\\Web\\Controllers\\AuthController#register'],
    ['POST', '/logout', 'App\\Web\\Controllers\\AuthController#logout', ['middleware' => [AuthMiddleware::class]]],

    // Mot de passe oublié : formulaire, envoi (PHP mail() ou Mailjet), puis nouveau mot de passe.
    ['GET', '/forgot-password', 'App\\Web\\Controllers\\AuthController#showForgot'],
    ['POST', '/forgot-password', 'App\\Web\\Controllers\\AuthController#sendResetLink'],
    ['GET', '/reset-password', 'App\\Web\\Controllers\\AuthController#showReset'],
    ['POST', '/reset-password', 'App\\Web\\Controllers\\AuthController#resetPassword'],

    // Annonces 
    ['GET', '/listings', 'App\\Web\\Controllers\\ListingController#index'],
    ['GET', '/listings/create', 'App\\Web\\Controllers\\ListingController#create', ['middleware' => [AuthMiddleware::class]]],
    ['POST', '/listings', 'App\\Web\\Controllers\\ListingController#store', ['middleware' => [AuthMiddleware::class]]],
    ['GET', '/listings/[i:id]', 'App\\Web\\Controllers\\ListingController#show'],
    ['GET', '/listings/[i:id]/edit', 'App\\Web\\Controllers\\ListingController#edit', ['middleware' => [AuthMiddleware::class]]],
    ['POST', '/listings/[i:id]', 'App\\Web\\Controllers\\ListingController#update', ['middleware' => [AuthMiddleware::class]]],
    ['POST', '/listings/[i:id]/delete', 'App\\Web\\Controllers\\ListingController#delete', ['middleware' => [AuthMiddleware::class]]],

    // Comptes
    ['GET', '/account', 'App\\Web\\Controllers\\AccountController#edit', ['middleware' => [AuthMiddleware::class]]],
    ['POST', '/account', 'App\\Web\\Controllers\\AccountController#update', ['middleware' => [AuthMiddleware::class]]],
];
