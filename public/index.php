<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

use Talentia\Router;
use Talentia\Controllers\HomeController;
use Talentia\Controllers\AuthController;
use Talentia\Controllers\ProfileController;
use Talentia\Controllers\VideoController;
use Talentia\Controllers\SocialController;
use Talentia\Controllers\SearchController;
use Talentia\Controllers\ScoutController;
use Talentia\Controllers\MessageController;
use Talentia\Controllers\RatingController;
use Talentia\Controllers\WatchlistController;
use Talentia\Controllers\ReportController;

use Talentia\Controllers\Admin\DashboardController;
use Talentia\Controllers\Admin\UsersController;
use Talentia\Controllers\Admin\VideosController as AdminVideosController;

$router = new Router();

// Public
$router->get('/',                 [HomeController::class,    'feed']);
$router->get('/trending',         [HomeController::class,    'trending']);

// Auth
$router->get('/register',         [AuthController::class,    'showRegister']);
$router->post('/register',        [AuthController::class,    'register']);
$router->get('/login',            [AuthController::class,    'showLogin']);
$router->post('/login',           [AuthController::class,    'login']);
$router->post('/logout',          [AuthController::class,    'logout']);

// Profiles
$router->get('/profile/{id}',     [ProfileController::class, 'show']);
$router->get('/scout-activity',   [ProfileController::class, 'scoutActivity']);
$router->get('/me/edit',          [ProfileController::class, 'edit']);
$router->post('/me/edit',         [ProfileController::class, 'update']);

$router->post('/me/edit',         [ProfileController::class, 'update']);

// Videos
$router->get('/upload',           [VideoController::class,   'showUpload']);
$router->post('/upload',          [VideoController::class,   'upload']);
$router->get('/video/{id}',       [VideoController::class,   'show']);
$router->post('/video/{id}/like', [VideoController::class,   'toggleLike']);
$router->post('/video/{id}/comment',[VideoController::class, 'comment']);
$router->post('/video/{id}/delete',[VideoController::class,  'delete']);


// Social
$router->post('/follow/{id}',     [SocialController::class,  'toggle']);

// Scout
$router->get('/scout',            [ScoutController::class,   'browse']);
$router->get('/discover',         [ScoutController::class,   'browse']);
$router->get('/scout/contact/{id}',[ScoutController::class,  'showContact']);
$router->post('/scout/contact/{id}',[ScoutController::class, 'send']);

// Watchlist (scouts)
$router->get('/watchlist',                       [WatchlistController::class, 'index']);
$router->post('/watchlist/{id}/toggle',          [WatchlistController::class, 'toggle']);
$router->post('/watchlist/{id}/status',          [WatchlistController::class, 'updateStatus']);

// Scouting reports
$router->get('/reports',                                 [ReportController::class, 'index']);
$router->get('/reports/{id}',                            [ReportController::class, 'show']);
$router->get('/video/{id}/scout-report/new',             [ReportController::class, 'newForm']);
$router->post('/video/{id}/scout-report',                [ReportController::class, 'create']);
$router->post('/reports/{id}/delete',                    [ReportController::class, 'delete']);


// Messages (chat) — replaces single-shot scout contact form
$router->get('/messages',                  [MessageController::class, 'inbox']);
$router->get('/messages/{id}',             [MessageController::class, 'thread']);
$router->post('/messages/{id}/send',       [MessageController::class, 'send']);
$router->get('/messages/{id}/poll',        [MessageController::class, 'poll']);

// Ratings
$router->post('/rate/{id}',                [RatingController::class,  'rate']);

// Search
$router->get('/search',           [SearchController::class,  'index']);

// Admin
$router->get('/admin',            [DashboardController::class,'index']);
$router->get('/admin/users',      [UsersController::class,   'index']);
$router->post('/admin/users/{id}/ban', [UsersController::class, 'ban']);
$router->post('/admin/users/{id}/delete',[UsersController::class,'delete']);
$router->get('/admin/videos',     [AdminVideosController::class,'index']);
$router->post('/admin/videos/{id}/delete',[AdminVideosController::class,'delete']);

$router->dispatch();
