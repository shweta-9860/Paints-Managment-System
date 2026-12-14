<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaintCalculatorController extends Controller
{
    public function index()
    {
        return view('paint-calculator.index');
    }
}