<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function dashboard()
    {
        $totalLawyers = 2;
        $totalCases = 0;
        $totalDocuments = 0;

        return view('user.dashboard', compact('totalLawyers', 'totalCases', 'totalDocuments'));
    }

    public function cases()
    {
        $cases = [
            (object)[
                'id' => 1,
                'title' => 'Criminal Case - Theft',
                'lawyer_name' => 'Atty. Ansel Favron',
                'status' => 'Ongoing'
            ],
            (object)[
                'id' => 2,
                'title' => 'Civil Case - Property Dispute',
                'lawyer_name' => 'Atty. Charlotte Favron',
                'status' => 'Pending'
            ],
            (object)[
                'id' => 3,
                'title' => 'Fraud Investigation',
                'lawyer_name' => 'Atty. Kian Favron',
                'status' => 'Closed'
            ],
        ];

        return view('user.cases', compact('cases'));
    }

    public function viewCase($id)
    {
        $cases = [
            1 => (object)[
                'id' => 1,
                'title' => 'Criminal Case - Theft',
                'lawyer_name' => 'Atty. John Doe',
                'status' => 'Ongoing',
                'description' => 'A theft case involving stolen property from a local store.'
            ],
            2 => (object)[
                'id' => 2,
                'title' => 'Civil Case - Property Dispute',
                'lawyer_name' => 'Atty. Jane Smith',
                'status' => 'Pending',
                'description' => 'A civil case regarding land ownership dispute between two parties.'
            ],
            3 => (object)[
                'id' => 3,
                'title' => 'Fraud Investigation',
                'lawyer_name' => 'Atty. Carlos Dela Cruz',
                'status' => 'Closed',
                'description' => 'An investigation related to financial fraud and misrepresentation.'
            ],
        ];

        $case = $cases[$id] ?? null;
        if (!$case) {
            abort(404);
        }

        return view('user.view-case', compact('case'));
    }

    public function documents()
    {
        $documents = [
            (object)[
                'id' => 1,
                'title' => 'Affidavit Document',
                'case' => 'Criminal Case - Theft',
                'status' => 'Approved'
            ],
            (object)[
                'id' => 2,
                'title' => 'Court Order',
                'case' => 'Civil Case - Property Dispute',
                'status' => 'Pending'
            ],
        ];

        return view('user.documents', compact('documents'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('user.profile', compact('user'));
    }
}
