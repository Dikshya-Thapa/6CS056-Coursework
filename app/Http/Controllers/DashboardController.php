<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return match ($request->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'household' => redirect()->route('household.dashboard'),
            'collector' => redirect()->route('collector.dashboard'),
            default => abort(403),
        };
    }
}