<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CollectorController extends Controller
{
    public function index()
    {
        $collectors = User::where('role', 'collector')
            ->latest()
            ->paginate(10);

        return view('admin.collectors.index', compact('collectors'));
    }

    public function updateStatus(Request $request, User $collector)
    {
        abort_unless($collector->role === 'collector', 404);

        $validated = $request->validate([
            'collector_status' => [
                'required',
                'in:approved,rejected'
            ],
        ]);

        $updated = User::where('id', $collector->id)
            ->where('role', 'collector')
            ->where('collector_status', 'pending')
            ->update([
                'collector_status' => $validated['collector_status'],
            ]);

        if (!$updated) {
            return back()->withErrors([
                'approval' => 'This application has already been reviewed.',
            ]);
        }

        return redirect()
            ->route('admin.collectors.index')
            ->with('success', 'Collector status updated successfully.');
    }
}