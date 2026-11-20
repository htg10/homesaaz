<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PearlStayController extends Controller
{
    public function pearlStay()
    {
        return view('pearlStay.pearlStay');
    }
}
