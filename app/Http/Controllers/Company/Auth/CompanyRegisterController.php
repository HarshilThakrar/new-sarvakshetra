<?php

namespace App\Http\Controllers\Company\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompanyRegisterController extends Controller
{
    public function showRegisterForm()
    {
        $page = Page::first();
        return view('frontend.infixlmstheme.company.auth.register', compact('page'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'website_url' => 'required|url',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Handle logo upload
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logo = $request->file('logo');
                $logoName = Str::slug($request->company_name) . '-' . time() . '.' . $logo->getClientOriginalExtension();
                $logoPath = $logo->storeAs('company/logos', $logoName, 'public');
            }

            // Create user
            $user = User::create([
                'name' => $request->company_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => 7, // Assuming 7 is the role_id for companies
                'email_verified_at' => now(),
            ]);

            // Create company
            $company = Company::create([
                'user_id' => $user->id,
                'website_url' => $request->website_url,
                'logo' => $logoPath,
            ]);

            DB::commit();

            // You might want to log the user in here or send a verification email
            // auth()->login($user);

            return redirect()->route('company.login')->with('success', 'Registration successful! Please wait for admin approval.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Registration failed. Please try again.');
        }
    }
}