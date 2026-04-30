<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\EnsuresTenantIsSet;
use App\Models\MenuItem;
use App\Models\Category;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuItemController extends Controller
{
    use EnsuresTenantIsSet;

    protected TenantManager $tenant;

    public function __construct(TenantManager $tenant)
    {
        $this->tenant = $tenant;
    }

    public function index()
    {
        $this->ensureTenantContext();
        $items = MenuItem::with('category')->latest()->get();
        return view('manager.menu-items.index', compact('items'));
    }

    public function create()
    {
        $this->ensureTenantContext();
        $categories = Category::all();
        return view('manager.menu-items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->ensureTenantContext();

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('restaurant_id', $this->tenant->getRestaurantId()),
            ],
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string',
            'base_price'   => 'required|numeric|min:0',
            'image'        => 'nullable|image|max:2048',
            'prep_time'    => 'nullable|integer|min:0',
        ]);

        $item = new MenuItem($validated);
        $item->is_available = true;

        if ($request->hasFile('image')) {
            $item->image = $request->file('image')->store(
                'restaurants/' . $this->tenant->getRestaurantId() . '/menu',
                'public'
            );
        }

        $item->save();

        return redirect()->route('manager.menu-items.index')
            ->with('success', 'Menu item created.');
    }

    public function edit(MenuItem $menuItem)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($menuItem);
        $categories = Category::all();
        return view('manager.menu-items.edit', compact('menuItem', 'categories'));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($menuItem);

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('restaurant_id', $this->tenant->getRestaurantId()),
            ],
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string',
            'base_price'   => 'required|numeric|min:0',
            'image'        => 'nullable|image|max:2048',
            'prep_time'    => 'nullable|integer|min:0',
        ]);

        $menuItem->fill($validated);

        if ($request->hasFile('image')) {
            if ($menuItem->image) {
                Storage::disk('public')->delete($menuItem->image);
            }
            $menuItem->image = $request->file('image')->store(
                'restaurants/' . $menuItem->restaurant_id . '/menu',
                'public'
            );
        }

        $menuItem->save();

        return redirect()->route('manager.menu-items.index')
            ->with('success', 'Menu item updated.');
    }

    public function destroy(MenuItem $menuItem)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($menuItem);
        if ($menuItem->image) {
            Storage::disk('public')->delete($menuItem->image);
        }
        $menuItem->delete(); // soft delete
        return redirect()->route('manager.menu-items.index')
            ->with('success', 'Menu item deleted.');
    }

    public function toggleAvailability(MenuItem $menuItem)
    {
        $this->ensureTenantContext();
        $this->assertTenantAccess($menuItem);
        $menuItem->is_available = ! $menuItem->is_available;
        $menuItem->save();
        return back()->with('success', 'Availability toggled.');
    }
}
