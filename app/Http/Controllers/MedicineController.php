<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function medicine()
    {
        $category = Category::all();
        $company = Company::all();
        $allmedicine = Medicine::all();
        return view('medicines' , compact(
            'category',
            'company',
            'allmedicine'
        ));
    }
    public 
}
