<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function create()
    {
        return view('admin.restaurants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'location'          => ['nullable', 'string', 'max:255'],
            'phone'             => ['nullable', 'string', 'max:50'],
            'manager_name'      => ['required', 'string', 'max:255'],
            'manager_email'     => ['required', 'email', 'unique:users,email'],
            'manager_password'  => ['required', 'string', 'min:8'],
            'accountant_name'   => ['required', 'string', 'max:255'],
            'accountant_email'  => ['required', 'email', 'unique:users,email'],
            'accountant_password' => ['required', 'string', 'min:8'],
        ]);

        // Create restaurant
        $restaurant = Restaurant::create([
            'name'     => $validated['name'],
            'location' => $validated['location'] ?? null,
            'phone'    => $validated['phone'] ?? null,
        ]);

        // Create manager – set restaurant_id directly (not mass‑assignable)
        $manager = new User([
            'name'     => $validated['manager_name'],
            'email'    => $validated['manager_email'],
            'password' => bcrypt($validated['manager_password']),
            'role'     => 'manager',
        ]);
        $manager->restaurant_id = $restaurant->id;
        $manager->save();

        // Create accountant
        $accountant = new User([
            'name'     => $validated['accountant_name'],
            'email'    => $validated['accountant_email'],
            'password' => bcrypt($validated['accountant_password']),
            'role'     => 'accountant',
        ]);
        $accountant->restaurant_id = $restaurant->id;
        $accountant->save();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Restaurant and staff created successfully.');
    }
}
