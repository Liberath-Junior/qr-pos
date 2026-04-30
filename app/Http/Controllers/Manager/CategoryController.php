<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\EnsuresTenantIsSet;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use EnsuresTenantIsSet;

    public function index()
    {
        $this->ensureTenantContext();
        $categories = Category::latest()->get();
        return view('manager.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('manager.categories.create');
    }

    public function store(Request $request)
    {
        $this->ensureTenantContext();
        Category::create($request->validate(['name' => 'required|string|max:255']));
        return redirect()->route('manager.categories.index')
            ->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($category);
        return view('manager.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($category);
        $category->update($request->validate(['name' => 'required|string|max:255']));
        return redirect()->route('manager.categories.index')
            ->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($category);
        $category->delete();
        return redirect()->route('manager.categories.index')
            ->with('success', 'Category deleted.');
    }
}
