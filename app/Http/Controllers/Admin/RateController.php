<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rate;
use App\Models\ScrapCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RateController extends Controller
{
    public function index()
    {
        $rates = Rate::with('scrapCategory')
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.rates.index', compact('rates'));
    }

    public function create()
    {
        $categories = ScrapCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        $rate = new Rate([
            'is_active' => true,
            'effective_date' => now()->toDateString(),
        ]);

        return view(
            'admin.rates.form',
            compact('rate', 'categories')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'scrap_category_id' => [
                'required',
                'exists:scrap_categories,id'
            ],
            'price_per_kg' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:99999999.99'
            ],
            'effective_date' => [
                'required',
                'date',
                'before_or_equal:today'
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {

            $category = ScrapCategory::lockForUpdate()
                ->findOrFail($validated['scrap_category_id']);

            if (!$category->is_active) {
                throw ValidationException::withMessages([
                    'scrap_category_id' =>
                        'Please select an active scrap category.',
                ]);
            }

            if ($validated['is_active']) {
                $category->rates()
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            $category->rates()->create($validated);
        });

        return redirect()
            ->route('admin.rates.index')
            ->with('success', 'Rate created successfully.');
    }

    public function edit(Rate $rate)
    {
        $rate->load('scrapCategory');

        return view('admin.rates.form', compact('rate'));
    }

    public function update(Request $request, Rate $rate)
    {
        $validated = $request->validate([
            'price_per_kg' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:99999999.99'
            ],
            'effective_date' => [
                'required',
                'date',
                'before_or_equal:today'
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($rate, $validated) {

            $category = ScrapCategory::lockForUpdate()
                ->findOrFail($rate->scrap_category_id);

            $currentRate = $category->rates()
                ->findOrFail($rate->id);

            if ($validated['is_active'] && !$category->is_active) {
                throw ValidationException::withMessages([
                    'is_active' =>
                        'An inactive category cannot have an active rate.',
                ]);
            }

            if ($validated['is_active']) {
                $category->rates()
                    ->where('id', '!=', $currentRate->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            $currentRate->update($validated);
        });

        return redirect()
            ->route('admin.rates.index')
            ->with('success', 'Rate updated successfully.');
    }

    public function destroy(Rate $rate)
    {
        DB::transaction(function () use ($rate) {

            $category = ScrapCategory::lockForUpdate()
                ->findOrFail($rate->scrap_category_id);

            $currentRate = $category->rates()
                ->findOrFail($rate->id);

            if ($currentRate->is_active) {
                throw ValidationException::withMessages([
                    'delete' =>
                        'An active rate cannot be deleted.',
                ]);
            }

            $currentRate->delete();
        });

        return redirect()
            ->route('admin.rates.index')
            ->with('success', 'Rate deleted successfully.');
    }
}