<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FrontendManage\Entities\FrontPage;

class OurLearnersController extends Controller
{
       public function index(Request $request)
    {
        try {
            if (hasDynamicPage()) {
                $row = FrontPage::where('slug', '/our-learners')->first();
                $details = dynamicContentAppend($row->details);
                return view('aorapagebuilder::pages.show', compact('row', 'details'));
            } else {
                // Static content loading logic (if needed in future)
                $frontendContent = FrontPage::first(); // Or any condition you want
                return view('frontend.infixlmstheme.pages.Our-Learners', compact('frontendContent'));
            }
        } catch (\Exception $e) {
            GettingError($e->getMessage(), url()->current(), request()->ip(), request()->userAgent());
        }
    }
}