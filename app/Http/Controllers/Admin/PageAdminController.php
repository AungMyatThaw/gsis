<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PageAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pageAdmins = User::where('role', 'page_admin')
            ->latest()
            ->get();

        return view('pages.admin.page-admins', compact('pageAdmins'));
    }

    private function messages(): array
    {
        return [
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
        $request->validateWithBag('add_page_admin', [
            'name' => ['required', 'string', 'max:250'],
            // 'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'digits_between:7,15', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
        ], $this->messages());

        User::create([
            'name' => $request->name,
            'email' => null,
            'phone' => $request->phone,
            'password' => $request->password,
            'role' => 'page_admin',
        ]);

        return redirect()
            ->route('admin.page-admins.index')
            ->with('success', 'Page admin added.');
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
    public function update(Request $request, User $pageAdmin)
    {
        abort_unless($pageAdmin->role === 'page_admin', 404);

        $request->validateWithBag('edit_page_admin', [
            'name' => ['required', 'string', 'max:250'],
            // 'email' => [
            //     'nullable',
            //     'email',
            //     'max:255',
            //     Rule::unique('users', 'email')->ignore($pageAdmin->id),
            // ],
            'phone' => [
                'required',
                'digits_between:7,15',
                Rule::unique('users', 'phone')->ignore($pageAdmin->id),
            ],
            // 'password' => ['required', 'string', 'min:6', 'max:100'],
        ], $this->messages());

        $pageAdmin->update([
            'name' => $request->name,
            'email' => null,
            'phone' => $request->phone,
            // 'password' => $request->password, // plain text as requested
        ]);

        return redirect()
            ->route('admin.page-admins.index')
            ->with('success', 'Page admin updated.');
    }

    /**
     * Reset Password for page admin
     */

    public function resetPassword(Request $request, User $pageAdmin)
    {
        $request->validateWithBag('reset_page_admin', [
            'user_id'  => ['required', 'exists:users,id'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
        ]);

        $pageAdmin = User::findOrFail($request->user_id);

        abort_unless($pageAdmin->role === 'page_admin', 404);

        $pageAdmin->update([
            'password' => $request->password, // cast hashes automatically
        ]);

        return back()->with('success', 'Password reset successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $pageAdmin)
    {
        abort_unless($pageAdmin->role === 'page_admin', 404);

        $pageAdmin->delete();

        return redirect()
            ->route('admin.page-admins.index')
            ->with('success', 'Page admin deleted.');
    }
}
