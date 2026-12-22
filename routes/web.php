<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('people', 'pages::people.index')->name('people.index');
    Route::livewire('people/create', 'pages::people.create')->name('people.create');
    Route::livewire('people/{person}/edit', 'pages::people.edit')->name('people.edit');

    Route::livewire('client', 'pages::client.index')->name('client.index');
    Route::livewire('client/create', 'pages::client.create')->name('client.create');
});

require __DIR__.'/settings.php';
