<?php

namespace App\Http\Controllers;

use Barryvdh\Elfinder\ElfinderController;

class FileManagerController extends ElfinderController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show()
    {
        return view('vendor.elfinder.tinymce5');
    }
    
}
