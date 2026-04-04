<?php

return [
    'paths' => [
        resource_path('views'),
    ],

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views'))
    ),

    /*
     * Blade View Compiler
     *
     * This setting controls whether Blade will cache compiled views.
     * Set to false for development to always recompile views.
     */
    'cache' => false,

];
