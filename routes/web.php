<?php

use Illuminate\Support\Facades\Route;

use App\Support\SiteData;

Route::get('/', function () {
    $novedades = SiteData::latestNews(3);
    return view('home', compact('novedades'));
})->name('home');

Route::view('/sobre', 'about')->name('about');
Route::view('/proyectos', 'projects')->name('projects');
Route::view('/miembros', 'members')->name('members');
Route::view('/contacto', 'contact')->name('contact');
Route::view('/software-id', 'software_id')->name('software_id');
Route::view('/benchmarks', 'benchmarks')->name('benchmarks');
Route::view('/transferencia/areas', 'transfer_areas')->name('transfer_areas');
Route::view('/transferencia/proyectos', 'transfer_projects')->name('transfer_projects');
Route::view('/transferencia/software', 'transfer_software')->name('transfer_software');
Route::view('/software-desarrollado', 'software_desarrollado')->name('software_desarrollado');
Route::view('/transferencia', 'transfer_intro')->name('transfer_intro');
Route::view('/informacion/reconocimientos', 'info_awards')->name('info_awards');



Route::get('/buscar', function () {
    $q = request('q', '');
    return view('search', compact('q'));
})->name('search');


Route::get('/contacto', function () {
    return view('contact');
})->name('contact');



use Illuminate\Support\Facades\Session;

Route::get('/lang/{locale}', function ($locale) {
    if (!in_array($locale, ['es', 'en'])) {
        $locale = 'es';
    }
    Session::put('locale', $locale);
    return redirect()->back();
})->name('lang.switch');




