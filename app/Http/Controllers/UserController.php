<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tenant;

class UserController extends Controller
{
  public function index()
  {
    $users = User::with('tenant')->latest()->get();
    $tenants = Tenant::orderBy('name')->get();
    return view('welcome', compact('users', 'tenants'));
  }

  public function create()
  {
    return redirect()->route('users.index');
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string',
      'email' => 'required|email',
      'tenant_id' => 'required|exists:tenants,id'
    ]);

    $user = User::withTrashed()
      ->forTenant($request->tenant_id)
      ->where(function ($query) use ($validated) {
        $query->where('name', $validated['name'])
          ->orWhere('email', $validated['email']);
      })
      ->first();

    // if ($user) {
    //   if ($user->trashed()) {
    //     $user->restore();
    //     $user->update($validated);
    //     return redirect()->route('users.index')
    //       ->with('success', 'User restored successfully');
    //   }

    //   return back()->with('error', 'User already exists');
    // }

    User::create($validated);
    return redirect()->route('users.index')
      ->with('success', 'User created successfully');
  }

  public function destroy(User $user)
  {
    $user->delete();
    return back()->with('success', 'User deleted successfully');
  }
}
