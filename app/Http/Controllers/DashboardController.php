<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Yalnız daxil olan istifadəçinin hesabatlarını çəkirik
        $reports = Report::where('user_id', Auth::id())->orderBy('date', 'asc')->get();
        return view('dashboard', compact('reports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'ad_spend' => 'required|numeric',
            'income' => 'required|numeric',
        ]);

        

        Report::create([
            'user_id' => Auth::id(), // Müştərinin ID-si avtomatik yazılır
            'date' => $request->date,
            'ad_spend' => $request->ad_spend,
            'income' => $request->income,
        ]);

        return redirect()->route('dashboard')->with('success', 'Hesabat əlavə edildi!');
    }

    public function destroy(Report $report)
{
    // Təhlükəsizlik: Yalnız hesabatın sahibi silə bilsin
    if ($report->user_id !== Auth::id()) {
        abort(403);
    }

    $report->delete();
    return redirect()->route('dashboard')->with('success', 'Məlumat silindi!');
}
}