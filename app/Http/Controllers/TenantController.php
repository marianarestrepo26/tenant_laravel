<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class TenantController extends Controller
{
    public function create()
    {
        return view('tenants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'string', 'alpha_dash', 'max:255', 'unique:tenants,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $tenant = Tenant::create([
            'id' => $validated['id'],
        ]);

        $tenant->domains()->create([
            'domain' => $validated['id'] . '.' . (collect(config('tenancy.central_domains'))->contains('localhost') ? 'localhost' : config('tenancy.central_domains')[0]),
        ]);

        // Create the admin user for this tenant
        // We need to initialize the tenant to interact with its database
        tenancy()->initialize($tenant);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // Password hashing is handled by model cast usually, but check User model
        ]);

        tenancy()->end();

        return redirect()->route('tenants.create')->with('success', 'Tenant created successfully! Domain: ' . $tenant->domains->first()->domain);
    }
}
