<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Product;
use App\Models\RecognitionJob;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'companies' => Company::all(),
            'products' => Product::with('company')->get(),
            'recentJobs' => RecognitionJob::with('company')->latest()->take(10)->get(),
        ]);
    }
}
