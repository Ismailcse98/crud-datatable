<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// category route start
Route::get('category',[CategoryController::class, 'index'])->name('category');
Route::get('category-data',[CategoryController::class, 'categoryDataService'])->name('category-data');
Route::get('add-category',[CategoryController::class, 'addCategory'])->name('add-category');
Route::post('save-category',[CategoryController::class, 'saveCategory'])->name('save-category');
Route::get('edit-category/{categoryId}',[CategoryController::class, 'editCategory'])->name('edit-category');
Route::put('update-category/{categoryId}',[CategoryController::class, 'updateCategory'])->name('update-category');
Route::get('active-category/{categoryId}',[CategoryController::class, 'activeCategory'])->name('active-category');
Route::get('inactive-category/{categoryId}',[CategoryController::class, 'inactiveCategory'])->name('inactive-category');
Route::delete('delete-category/{categoryId}',[CategoryController::class, 'deleteCategory'])->name('delete-category');
// category route end