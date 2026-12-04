<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
   public function category()
   {
      $allcategory = Category::all();
    return view('categories',compact('allcategory'));
   }

   public function categorystore(Request $request)
   {
      $request->validate([
         'name' => 'required',
         'icontype' => 'required',
         'productcount'=>'required',
         'stock'=>'required',
         'desc'=>'required'
      ]);

      Category::create([
         'name' => $request->name,
         'icontype' => $request->icontype,
         'productcount'=>$request->productcount,
         'stock'=>$request->stock,
         'desc'=>$request->desc
      ]);

      return back()->with('success','category added successfully');
   }


}
