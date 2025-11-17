<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;


$directories = Storage::directories('uploads/public/pdf/');
foreach ($directories as $directory) {
    $name = explode('uploads/public/pdf/', $directory)[1];
    $files = Storage::files($directory);
    foreach ($files as $file ) {
        $nameFile = explode("uploads/public/pdf/$name", $file)[1];
//        $nameFile = str_replace(' ', '%20', $nameFile);
        Route::get("/pdf/$name/$nameFile", function () use ($directory, $file) {
            dump($file);
            return response()->file(storage_path('app/' . $file));
        });
    }
}

Route::get('{locale}/download-pdf-rating/{form_id}/{calc}', 'Rw\Impulsabalears\Controllers\PdfController@generatePdfRating');
Route::get('{locale}/download-pdf-esg/{pdf_id}', 'Rw\Impulsabalears\Controllers\PdfController@generatePdfESG');
