<?php

namespace App\Http\Controllers;
use App\Models\user_data;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class user_controller extends Controller
{
    public function index()
    {
        $dataCustomer = DB::table('user_data')->get();
        return view('customer', compact('dataCustomer'));
    }
}
