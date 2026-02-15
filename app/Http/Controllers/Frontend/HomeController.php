<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get impact statistics from database
        $totalMembers = Member::where('status', 'approved')->count();
        
        // Approximate teen mothers by age range
        $teenMothers = Member::where('status', 'approved')
            ->where('number_of_children', '>', 0)
            ->whereRaw('TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 15 AND 22')
            ->count();
        
        $stats = [
            'trained' => $totalMembers ?: 500, // Fallback to provided stats if no data
            'teen_mothers' => $teenMothers ?: 300,
            'enterprises' => 150, // This could come from a separate model or be static
            'communities' => 20, // This could come from a separate model or be static
        ];

        return view('frontend.home', compact('stats'));
    }
}