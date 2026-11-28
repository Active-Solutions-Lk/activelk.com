<?php
declare(strict_types=1);

namespace App\Controllers;

use Src\Request;
use Src\Response;

class AboutController {
    public function index(Request $req): Response {
        return view('about/index');
    }
}
