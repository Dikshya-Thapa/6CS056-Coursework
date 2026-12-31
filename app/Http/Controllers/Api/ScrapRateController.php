<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rate;
use App\Models\ScrapCategory;

class ScrapRateController extends Controller
{
    public function categories()
    {
        $categories = ScrapCategory::where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'description'
            ]);

        return response()->json([
            'data' => $categories,
        ]);
    }

    public function index()
    {
        $rates = Rate::with('scrapCategory:id,name')
            ->where('is_active', true)
            ->whereDate('effective_date', '<=', today())
            ->whereHas('scrapCategory', function ($query) {
                $query->where('is_active', true);
            })
            ->get()
            ->map(function ($rate) {
                return [
                    'id' => $rate->id,
                    'scrap_category_id' => $rate->scrap_category_id,
                    'category' => $rate->scrapCategory->name,
                    'price_per_kg' => $rate->price_per_kg,
                    'effective_date' =>
                        $rate->effective_date->toDateString(),
                ];
            });

        return response()->json([
            'data' => $rates,
        ]);
    }

    public function show(ScrapCategory $scrapCategory)
    {
        abort_unless($scrapCategory->is_active, 404);

        $rate = $scrapCategory->rates()
            ->where('is_active', true)
            ->whereDate('effective_date', '<=', today())
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->firstOrFail();

        return response()->json([
            'data' => [
                'scrap_category_id' => $scrapCategory->id,
                'category' => $scrapCategory->name,
                'price_per_kg' => $rate->price_per_kg,
                'effective_date' =>
                    $rate->effective_date->toDateString(),
            ],
        ]);
    }
}