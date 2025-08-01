<?php

namespace Modules\Companies\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\Companies\Entities\Company;
use Modules\Companies\Http\Requests\CompanyRequest;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Companies\Exports\CompaniesExport;
use Modules\Companies\Imports\CompaniesImport;

class CompaniesController extends Controller
{
    /**
     * Display a listing of companies
     */
    public function index()
    {
        return view('companies::index');
    }

    /**
     * Show the form for creating a new company
     */
    public function create()
    {
        return view('companies::create');
    }

    /**
     * Store a newly created company
     */
    public function store(CompanyRequest $request)
    {
        try {
            Company::create($request->validated());
            return redirect()->route('company.list')->with('success', 'Company created successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified company
     */
    public function show($id)
    {
        $company = Company::findOrFail($id);
        return view('companies::show', compact('company'));
    }

    /**
     * Show the form for editing the company
     */
    public function edit($id)
    {
        $company = Company::findOrFail($id);
        return view('companies::edit', compact('company'));
    }

    /**
     * Update the specified company
     */
    public function update(CompanyRequest $request, $id)
    {
        try {
            $company = Company::findOrFail($id);
            $company->update($request->validated());
            return redirect()->route('company.list')->with('success', 'Company updated successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified company
     */
    public function destroy($id)
    {
        try {
            $company = Company::findOrFail($id);
            $company->delete();
            return response()->json(['success' => 'Company deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get all companies data for DataTables
     */
    public function getAllCompanyData(Request $request)
    {
        $query = Company::query();
        
        return DataTables::of($query)
            ->addColumn('action', function($company) {
                return view('companies::partials.action-buttons', compact('company'))->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show company employees
     */
    public function companyEmployees($companyId)
    {
        $company = Company::with('employees')->findOrFail($companyId);
        return view('companies::employees', compact('company'));
    }

    /**
     * Show company branches
     */
    public function companyBranches($companyId)
    {
        $company = Company::with('branches')->findOrFail($companyId);
        return view('companies::branches', compact('company'));
    }

    /**
     * Show import view
     */
    public function importView()
    {
        return view('companies::import');
    }

    /**
     * Process import
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new CompaniesImport, $request->file('file'));
            return back()->with('success', 'Companies imported successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Export companies
     */
    public function export()
    {
        return Excel::download(new CompaniesExport, 'companies_'.date('Y-m-d').'.xlsx');
    }

    /**
     * Company profile (for company dashboard)
     */
    public function profile()
    {
        $company = auth()->user()->company;
        return view('companies::dashboard.profile', compact('company'));
    }

    /**
     * Update company profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $company = auth()->user()->company;
            $company->update($request->all());
            return back()->with('success', 'Profile updated successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}