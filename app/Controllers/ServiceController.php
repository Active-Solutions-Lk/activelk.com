<?php
declare(strict_types=1);

namespace App\Controllers;

use Src\Request;
use Src\Response;
use App\Models\ServiceContent;

class ServiceController {
    public function index(Request $req): Response {
        return view('services/index', [
            'services' => ServiceContent::getAll(),
        ]);
    }
}
