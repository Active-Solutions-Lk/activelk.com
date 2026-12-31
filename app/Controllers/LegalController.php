<?php
declare(strict_types=1);

namespace App\Controllers;

use Src\Request;
use Src\Response;
use App\Models\LegalContent;

class LegalController {
    public function privacyPolicy(Request $req): Response {
        return view('legal/show', [
            'pageKey' => LegalContent::PAGE_PRIVACY,
            'legal'   => LegalContent::getPage(LegalContent::PAGE_PRIVACY),
        ]);
    }

    public function termsOfUse(Request $req): Response {
        return view('legal/show', [
            'pageKey' => LegalContent::PAGE_TERMS,
            'legal'   => LegalContent::getPage(LegalContent::PAGE_TERMS),
        ]);
    }
}
