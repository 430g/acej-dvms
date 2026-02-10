<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function requestForm()
    {
        return view('visitor');
    }

    public function submitRequest(Request $request)
    {
        // Save visitor to DB or Firebase (pseudo code)
        $visitor = [
            'name' => $request->name,
            'id_number' => $request->id_number,
            'student_name' => $request->student_name,
            'type' => 'Temporary',
            'parent_approved' => false,
            'status' => 'Pending'
        ];

        // Here you would trigger SMS/USSD OTP to parent

        return "Request submitted! Parent will receive OTP for approval.";
    }
}
