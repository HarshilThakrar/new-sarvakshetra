<?php

namespace Modules\Companies\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CompanyApiController extends Controller
{
    public function index() { /* ... */ }
    public function show($id) { /* ... */ }
    public function store(Request $request) { /* ... */ }
    public function update(Request $request, $id) { /* ... */ }
    public function destroy($id) { /* ... */ }
}