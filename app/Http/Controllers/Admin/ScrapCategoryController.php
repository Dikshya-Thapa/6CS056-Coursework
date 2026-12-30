<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScrapCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScrapCategoryController extends Controller
{
    public function index()
    {
        $categories = ScrapCategory::withCount([
            'rates',
            'pickupItems'
        ])
            ->orderBy('name')
            ->paginate(10);

        return view(
            'admin.scrap-categories.index',
            compact('categories')
        );
    }

    public function create()
    {
        $category = new ScrapCategory([
            'is_active' => true,
        ]);

        return view(
            'admin.scrap-categories.form',
            compact('category')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:scrap_categories,name'
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000'
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        ScrapCategory::create($validated);

        return redirect()
            ->route('admin.scrap-categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(ScrapCategory $scrapCategory)
    {
        $category = $scrapCategory;

        return view(
            'admin.scrap-categories.form',
            compact('category')
        );
    }

    public function update(
        Request $request,
        ScrapCategory $scrapCategory
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('scrap_categories', 'name')
                    ->ignore($scrapCategory)
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000'
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        $scrapCategory->update($validated);

        return redirect()
            ->route('admin.scrap-categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(ScrapCategory $scrapCategory)
    {
        if (
            $scrapCategory->rates()->exists() ||
            $scrapCategory->pickupItems()->exists()
        ) {
            return back()->withErrors([
                'delete' => 'This category is in use. Deactivate it instead.',
            ]);
        }

        $scrapCategory->delete();

        return redirect()
            ->route('admin.scrap-categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}