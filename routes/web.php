<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
    // return view('welcome');
});

Auth::routes();

Route::group(['middleware' => ['auth']], function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/barcode', [App\Http\Controllers\Generate\GenerateController::class, 'barcode'])->name('barcode');
    // Generate
    Route::get('/generate', [App\Http\Controllers\Generate\GenerateController::class, 'index'])->name('generate');
    Route::post('/generate/add', [App\Http\Controllers\Generate\GenerateController::class, 'add'])->name('generate.add');
    Route::get('/generate/list', [App\Http\Controllers\Generate\GenerateController::class, 'list'])->name('generate.list');
    Route::get('/generate/single_generate', [App\Http\Controllers\Generate\GenerateController::class, 'single_generate'])->name('generate.single_generate');
    // Form
    Route::get('/form', [App\Http\Controllers\Form\FormController::class, 'index'])->name('form');
    Route::post('/tickets/upload', [App\Http\Controllers\Form\FormController::class, 'upload'])->name('tickets.upload');
    // Tickets
    Route::get('/tickets', [App\Http\Controllers\Ticket\TicketController::class, 'index'])->name('tickets');
    Route::get('/tickets/delete', [App\Http\Controllers\Ticket\TicketController::class, 'delete'])->name('tickets.delete');
    // Tickets Sold
    Route::get('/tickets/sold', [App\Http\Controllers\Ticket\TicketController::class, 'tickets_sold'])->name('tickets.sold');
    Route::get('/tickets/sold/delete', [App\Http\Controllers\Ticket\TicketController::class, 'delete_sold'])->name('tickets.sold.delete');
});
