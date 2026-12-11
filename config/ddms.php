<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Pengaturan Sistem DDMS
    |--------------------------------------------------------------------------
    */

    'document_number_prefix' => env('DDMS_DOC_PREFIX', 'DOC'),

    'document_number_auto' => env('DDMS_DOC_NUMBER_AUTO', true),

    'storage_disk' => env('DDMS_STORAGE_DISK', 'local'),

    'storage_directory' => 'documents',

    // Maksimum ukuran file dalam KB (5 MB = 5120 KB)
    'max_file_size_kb' => 5120,

    // Pagination default
    'per_page' => 15,
];
