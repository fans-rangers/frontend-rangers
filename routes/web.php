<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Portal Pages
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/livros', [PortalController::class, 'books'])->name('books.index');
Route::post('/livros/progresso', [PortalController::class, 'toggleBookProgress'])
    ->middleware('auth')
    ->name('books.progress');

Route::get('/autor', [PortalController::class, 'author'])->name('author.index');
Route::post('/autor/homenagem', [PortalController::class, 'storeTribute'])->name('author.tribute');

Route::get('/personagens', [PortalController::class, 'characters'])->name('characters.index');

Route::get('/downloads', [PortalController::class, 'downloads'])->name('downloads.index');
Route::post('/downloads/{resource:slug}/registrar', [PortalController::class, 'trackDownload'])
    ->name('downloads.track');

// Forum
Route::prefix('forum')->name('forum.')->group(function () {
    Route::get('/', [ForumController::class, 'index'])->name('index');
    Route::get('/minha-estante', [PortalController::class, 'myShelf'])
        ->middleware('auth')
        ->name('shelf');
    Route::post('/minha-estante/lote', [PortalController::class, 'bulkBookProgress'])
        ->middleware('auth')
        ->name('shelf.bulk');
    Route::get('/novo', [ForumController::class, 'create'])
        ->middleware('auth')
        ->name('create');
    Route::post('/topicos', [ForumController::class, 'store'])
        ->middleware('auth')
        ->name('store');
    Route::get('/topicos/{topic:slug}', [ForumController::class, 'show'])->name('show');
    Route::post('/topicos/{topic:slug}/respostas', [ForumController::class, 'storeReply'])
        ->middleware('auth')
        ->name('replies.store');
    Route::post('/topicos/{topic:slug}/apoiar', [ForumController::class, 'toggleLike'])
        ->middleware('auth')
        ->name('topics.like');
});

// Authentication & Password Recovery (Criptografado + envio via comercial@coutotech.com.br)
Route::get('/login', fn () => redirect()->route('forum.index')->with('error', 'Faça login na Cabana de Acesso para continuar.'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/alistamento', [AuthController::class, 'showRegister'])->name('register');
Route::post('/alistamento', [AuthController::class, 'register'])->name('register.store');
Route::get('/esqueci-senha', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/esqueci-senha', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/redefinir-senha/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/redefinir-senha', [AuthController::class, 'resetPassword'])->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
