<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SuperAdminController extends Controller
{

    /**
     * Auth 
     */
    // private function authorizeSuperAdmin(): void
    // {
    //     abort_unless(auth()->user()?->role === 'super_admin', 404);
    // }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $superAdmins = User::where('role', 'super_admin')
            ->latest()
            ->get();

        return view('pages.admin.super-admins', compact('superAdmins'));
    }

    private function messages(): array
    {
        return [
            'email.required' => 'Email is required for super admins because password reset uses email.',
            'email.unique' => 'This email is already used by another account.',
            'phone.digits_between' => 'Phone must contain numbers only (7 to 15 digits).',
            'phone.unique' => 'This phone number is already used by another account.',
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     //
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $this->authorizeSuperAdmin();

        $request->validateWithBag('add_super_admin', [
            'name' => ['required', 'string', 'max:250'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'digits_between:7,15', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6', 'max:250'],
        ], $this->messages());

        User::create([
            'name' => $request->name,
            'email' => $request->email, // required for super admin
            'phone' => $request->phone,
            'password' => Hash::make($request->password), // hashed
            'role' => 'super_admin',
        ]);

        return redirect()
            ->route('admin.super-admins.index')
            ->with('success', 'Super admin added.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(string $id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $superAdmin)
    {
        abort_unless($superAdmin->role === 'super_admin', 404);

        $request->validateWithBag('edit_super_admin', [
            'name' => ['required', 'string', 'max:250'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($superAdmin->id),
            ],
            'phone' => [
                'required',
                'digits_between:7,15',
                Rule::unique('users', 'phone')->ignore($superAdmin->id),
            ],
        ], $this->messages());

        // Password is intentionally NOT validated or updated here.
        // Super Admin password reset is done outside the dashboard via OTP to email.
        $superAdmin->update($request->only(['name', 'email', 'phone']));

        return redirect()
            ->route('admin.super-admins.index')
            ->with('success', 'Super admin updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(string $id)
    // {
    //     //
    // }
}
