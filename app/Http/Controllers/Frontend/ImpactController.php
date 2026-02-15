<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Http\Request;

class ImpactController extends Controller
{
    public function index()
    {
        // Get counts from database
        $totalMembers = Member::where('status', 'approved')->count();
        
        // For teen mothers, we can approximate by age and children
        // Since we don't have is_teen_mother field, we'll use a placeholder or calculate differently
        $teenMothers = Member::where('status', 'approved')
            ->where('number_of_children', '>', 0)
            ->whereRaw('TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 15 AND 22')
            ->count();
        
        $metrics = [
            'trained' => $totalMembers ?: 2437, // Fallback to provided stats if no data
            'teen_mothers' => $teenMothers ?: 890,
            'cooperatives' => 12,
            'employment_rate' => 78,
            'savings' => 4200000, // KES
            'revenue' => 12100000, // KES
        ];

        return view('frontend.impact', compact('metrics'));
    }
}