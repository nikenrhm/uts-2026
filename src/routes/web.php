<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\HomePage::class);

Route::get('/projects', \App\Livewire\ProjectPage::class);

Route::get('/contact', \App\Livewire\ContactPage::class);