<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

// Home Page
Route::get('/', [PortfolioController::class, 'home'])->name('home');

// About Page
Route::get('/about', [PortfolioController::class, 'about'])->name('about');

// Projects Page
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');

// Skills Page
Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');

// Contact Page
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');

// Contact Form Submit
Route::post('/contact', [PortfolioController::class, 'sendContact'])->name('contact.send');