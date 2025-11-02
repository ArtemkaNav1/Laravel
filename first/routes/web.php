<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('start');
});

Route::get('/table', function () {
    $tableData = [
        ['Line 1', 23, 123, 43, 12, 76, 34, 89, 45],
        ['Line 2', 23, 123, 43, 12, 76, 56, 78, 90],
        ['Line 3', 34, 63, 25, 7, 23, 12, 45, 67],
        ['Line 4', 23, 23, 23, 23, 23, 23, 23, 23],
        ['Line 5', 23, 23, 23, 23, 23, 23, 23, 23],
        ['Line 6', 23, 23, 23, 23, 23, 23, 23, 23],
        ['Line 7', 23, 23, 23, 23, 23, 23, 23, 23],
        ['Line 8', 23, 23, 23, 23, 23, 23, 23, 23],
    ];
    
    $headers = ['Заголовок', 'Header 1', 'Header 2', 'Header 3', 'Header 4', 'Header 5', 'Header 6', 'Header 7', 'Header 8'];
    
    return view('table.list', compact('tableData', 'headers'));
});

// Новый маршрут для страницы с меню
Route::get('/menu', function () {
    return view('menu.page');
});