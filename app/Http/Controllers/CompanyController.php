<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function company(){
        $allcompany = Company::all();
        return view('companies',compact('allcompany'));
    }
    public function companystore(Request $request)
    {
     $data = $request->validate([
        'companyname' => 'required',
        'partenerstatus' => 'required',
        'contactperson' => 'required',
        'location' => 'required',
        'stockcount' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'desc' => 'required'
      ]);

      Company::create($data);
      return back()->with('success','Company created successfully');
    }
    
    public function companydestroy($id){
        
        $company = Company::findOrFail($id);
        $company->delete();
        return back()->with('success','Company deleted successfully');
    }
}
