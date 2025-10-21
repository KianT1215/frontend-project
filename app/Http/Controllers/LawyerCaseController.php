<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LawyerController extends Controller
{
    public function dashboard()
    {
        return view('lawyer.dashboard', [
            'totalLawyers' => 2,
            'totalCases' => 0,
            'totalDocuments' => 0,
        ]);
    }
}
