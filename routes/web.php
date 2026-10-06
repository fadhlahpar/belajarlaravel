<?php

use Illuminate\Support\Facades\Route;

Route::get('/pages', function () {
    return view('pages', [
        'nama' => 'wowo',
        'nim' => '1234211',
        'kelas' => '23',
        'status' => 'aktif',
    ]);
});

Route::get('/beranda', function () {
    return view('beranda');
});
