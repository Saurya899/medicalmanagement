<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function company(){
        return view('companies');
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
}
