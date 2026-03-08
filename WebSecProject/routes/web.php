<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/* EVEN PAGE */
Route::get('/even', function () {
    return view('even');
});

/* PRIME PAGE */
Route::get('/prime', function () {
    return view('prime');
});

/* MULTIPLICATION PAGE */
Route::get('/multable/{j}', function ($j) {
    return view('multable', compact('j'));
});

/* MINI TEST (LAB 2/1) */
Route::get('/minitest', function () {

    $bill = (object)[
        'bill_no' => 'B1001',
        'customer' => 'Malak Islam',
        'items' => [
            (object)['name' => 'Milk', 'qty' => 2, 'price' => 25],
            (object)['name' => 'Bread', 'qty' => 3, 'price' => 5],
            (object)['name' => 'Rice', 'qty' => 1, 'price' => 40],
        ]
    ];

    return view('minitest', compact('bill'));
});

/* TRANSCRIPT (LAB 2/2) */
Route::get('/transcript', function () {

    $student = [
        'name' => ' Malak Islam',
        'id' => '240102389',
        'level' => 'Level 2'
    ];

    $courses = [
        ['title'=>'Advanvced Network','credit'=>3,'grade'=>'A+'],
        ['title'=>'Web programming','credit'=>3,'grade'=>'B+'],
        ['title'=>'cyber&information security','credit'=>2,'grade'=>'A'],
        ['title'=>'operating systems','credit'=>3,'grade'=>'B+']
    ];

    return view('transcript', compact('student','courses'));
});

/* PRODUCTS (LAB 2/3) */
Route::get('/products', function () {

    $products = [
        [
            'name'=>'Laptop Dell XPS',
            'image'=>'https://via.placeholder.com/300',
            'price'=>25000,
            'description'=>'High performance laptop.'
        ],
        [
            'name'=>'iPhone 15',
            'image'=>'https://via.placeholder.com/300',
            'price'=>40000,
            'description'=>'Latest Apple smartphone.'
        ],
        [
            'name'=>'Gaming Headset',
            'image'=>'https://via.placeholder.com/300',
            'price'=>1500,
            'description'=>'Professional gaming headset.'
        ]
    ];

    return view('products.list', compact('products'));
});

/* CALCULATOR (LAB 2/4) */
Route::get('/calculator', function () {
    return view('calculator');
});

/* GPA SIMULATOR (LAB 2/5) */
Route::get('/gpa', function () {

    $courses = [
        ['code'=>'CS301','title'=>'Network Security','credit'=>3],
        ['code'=>'CS302','title'=>'Web Development','credit'=>3],
        ['code'=>'CS303','title'=>'Cloud Computing','credit'=>2],
        ['code'=>'CS304','title'=>'Digital Forensics','credit'=>3]
    ];

    return view('gpa', compact('courses'));
});