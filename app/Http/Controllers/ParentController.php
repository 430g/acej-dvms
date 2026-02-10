<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParentController extends Controller
{
    public function approve($visitor_id)
    {
        // Fetch visitor from DB/Firebase using $visitor_id
        $visitor = (object)[
            'id' => $visitor_id,
            'name' => 'John Doe',
            'student_name' => 'Alice Doe'
        ];

        return view('parent', compact('visitor'));
    }

    public function confirm(Request $request)
    {
        $visitor_id = $request->visitor_id;
        $otp = $request->otp;

        // Verify OTP (pseudo logic)
        if ($otp === '1234') {  // Replace with real OTP check
            // Mark visitor as approved
            return "Visitor approved! Receptionist notified.";
        } else {
            return "Invalid OTP. Approval failed.";
        }
    }
}
