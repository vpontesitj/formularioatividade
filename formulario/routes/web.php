<?php
require __DIR__.'/auth.php';

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrincipalController;
use App\Http\Controllers\ProfileController;


Route::get('/', function(){ return PrincipalController::home(); })->name('home');
Route::get('/cursos', function(){ return PrincipalController::cursos(); })->name('cursos');
Route::get('/cont', function(){ return PrincipalController::contato(); })->name('contato');


Route::get('/welcome', function () {
    return redirect()->route('login');
});


Route::get('/dashboard', function () {
    return view('dashboard'); 
})->middleware(['auth'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Fallback - Página não encontrada
Route::fallback(function () {
    echo 'Olá Usuário! A página que você tentou acessar não foi encontrada. 
    <a href="'.route('home').'">CLIQUE AQUI</a> para ir para a página inicial.';
});
