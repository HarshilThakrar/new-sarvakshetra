<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\FrontendManage\Entities\FrontPage;

use Illuminate\Http\Request;

class PlacementPartnersController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (hasDynamicPage()) {
                $row = FrontPage::where('slug', '/placement-partners')->first();
                $details = dynamicContentAppend($row->details);
                return view('aorapagebuilder::pages.show', compact('row', 'details'));
            } else {
                // Static content loading logic (if needed in future)
                $frontendContent = FrontPage::first(); // Or any condition you want
                return view('frontend.infixlmstheme.pages.placement-partners', compact('frontendContent'));
            }
        } catch (\Exception $e) {
            GettingError($e->getMessage(), url()->current(), request()->ip(), request()->userAgent());
        }
    }
}
