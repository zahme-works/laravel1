<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users', [
            'users' => User::latest()->get(),
            'user'  => null,
        ]);
    }

    public function create()
    {
        // The form lives on the index page.
        return redirect()->route('users.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->messages());

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        return redirect()->route('users.edit', $user);
    }

    public function edit(User $user)
    {
        return view('users', [
            'users' => User::latest()->get(),
            'user'  => $user,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255',
                           Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], $this->messages());

        if (empty($data['password'])) {
            unset($data['password']);   // keep the old password
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted.');
    }

    private function messages(): array
    {
        return [
            'name.required'      => 'Please enter the full name.',
            'email.required'     => 'The email address is required.',
            'email.email'        => 'That does not look like a valid email address.',
            'email.unique'       => 'That email is already registered.',
            'password.required'  => 'Please enter a password.',
            'password.min'       => 'The password must be at least :min characters.',
            'password.confirmed' => 'The two passwords do not match.',
        ];
    }
}
