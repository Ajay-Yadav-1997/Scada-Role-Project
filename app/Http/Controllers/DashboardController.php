<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function admin(){
         return view('dashboards.admin');
    }
     public function inspector(){
        return view('dashboards.inspector');
    }

     public function operator(){
        return view('dashboards.operator');
    }
}
