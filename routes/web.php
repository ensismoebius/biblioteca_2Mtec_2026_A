<?php

use App\Http\Controllers\GeneroController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/livros', [LivroController::class, 'index'])->name('livros.index');
Route::get('/livros/{id}', [LivroController::class, 'show'])->name('livros.show');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/emprestimos/{id}/renovar', [EmprestimoController::class, 'renovar'])->name('emprestimos.renovar');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /**
     * rota resource de rutores(Issue #35)
     */
    Route::resource('autores', AutorController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('generos', GeneroController::class);
});

require __DIR__.'/auth.php';
