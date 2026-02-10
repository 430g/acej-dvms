<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReceptionistController extends Controller
{
    public function dashboard()
    {
        // Fetch all visitors (replace with real DB/Firebase data later)
        $visitors = [
            (object)[
                'name' => 'John Doe',
                'type' => 'Temporary',
                'visit_date' => '2026-02-10',
                'parent_approved' => true,
                'status' => 'Checked-in'
            ],
        ];

        return view('receptionist', compact('visitors'));
    }
}
