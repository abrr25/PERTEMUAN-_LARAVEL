<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () { 
return view('welcome'); 
}); 
Route::get('/halo', function () { 
return 'Halo Laravel!'; 
}); 

Route::get('/index', function () {
    return view('index');
});
Route::get('/produk', function () {
    return view('produk');
});
Route::get('/bio_brand', function () {
    return view('bio_brand');
});
Route::get('/bakso_mie', function () {
    return view('bakso_mie');
});
Route::get('/tela_tela', function () {
    return view('tela_tela');
});
Route::get('/pisang_nugget', function () {
    return view('pisang_nugget');
});
Route::get('/pisang_peppe', function () {
    return view('pisang_peppe');
});
Route::get('/dagtus', function () {
    return view('dagtus');
});
Route::get('/mie_jebew', function () {
    return view('mie_jebew');
});
Route::get('/cireng_isi', function () {
    return view('cireng_isi');
});