<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorController extends Controller
{
    public function index()
    {
        // code ho gya pura eda 
        $totalVisitors = Visitor::count();
        $uniqueVisitors = Visitor::distinct('ip_address')->count('ip_address');
        $recentVisitors = Visitor::orderBy('visited_at', 'desc')->limit(10)->get();

        $visitorsByDate = Visitor::select(
            DB::raw('DATE(visited_at) as date'),
            DB::raw('COUNT(*) as count')
        )
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->limit(30)
        ->get();

        return view('admin.visitors.index', compact('totalVisitors', 'uniqueVisitors', 'recentVisitors', 'visitorsByDate'));
    }

    public function show($id)
    {
        $visitor = Visitor::findOrFail($id);
        return view('admin.visitors.show', compact('visitor'));
    }
}
