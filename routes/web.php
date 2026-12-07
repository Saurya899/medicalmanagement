<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChangepasswordController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/',[AuthController::class,'login'])->name('login');
Route::post('logincheck',[AuthController::class,'logincheck'])->name('logincheck');
 
Route::middleware('auth')->group(function(){
 Route::get('dashboard',[DashboardController::class,'dashboard'])->name('dashboard');
 Route::get('medicine',[MedicineController::class,'medicine'])->name('medicines');
 Route::post('medicine.store',[MedicineController::class,'medicinestore'])->name('medicine.store');
 Route::get('customer',[CustomerController::class,'customer'])->name('customers');
 Route::get('supplier',[SupplierController::class,'supplier'])->name('suppliers');
 Route::get('company',[CompanyController::class,'company'])->name('companies');
 Route::post('company.store',[CompanyController::class,'companystore'])->name('company.store');
 Route::delete('company.destroy/{id}',[CompanyController::class,'companydestroy'])->name('company.destroy');
 Route::get('category',[CategoryController::class,'category'])->name('categories');
 Route::post('category.store',[CategoryController::class,'categorystore'])->name('category.store');
 Route::get('profile',[ProfileController::class,'profile'])->name('profile');
 Route::get('change-password',[ChangepasswordController::class,'changepassword'])->name('change-password');
 Route::post('logout',[AuthController::class,'logout'])->name('logout');
});
