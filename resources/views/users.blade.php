@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Users</h1>

    {{-- Success message --}}
    @if (session('success'))
        <div class="p-3 mb-4 border rounded bg-green-100">{{ session('success') }}</div>
    @endif

    {{-- All errors at once --}}
    @if ($errors->any())
        <div class="p-3 mb-4 border rounded bg-red-100">
            <p class="font-bold">Please fix the following:</p>
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- One form for both create and edit --}}
    <form method="POST"
          action="{{ $user ? route('users.update', $user) : route('users.store') }}"
          class="max-w-md space-y-3 mb-8">
        @csrf
        @if ($user)
            @method('PUT')
        @endif

        <h2 class="text-lg font-semibold">{{ $user ? 'Edit user' : 'Add user' }}</h2>

        <div>
            <label for="name">Name</label>
            <input id="name" type="text" name="name"
                   value="{{ old('name', $user->name ?? '') }}"
                   class="w-full border rounded p-2">
            @error('name')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" type="text" name="email"
                   value="{{ old('email', $user->email ?? '') }}"
                   class="w-full border rounded p-2">
            @error('email')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Password {{ $user ? '(leave blank to keep)' : '' }}</label>
            <input id="password" type="password" name="password"
                   class="w-full border rounded p-2">
            @error('password')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password"
                   name="password_confirmation" class="w-full border rounded p-2">
        </div>

        <button type="submit" class="bg-blue-700 text-white rounded px-4 py-2">
            {{ $user ? 'Update' : 'Save' }}
        </button>
        @if ($user)
            <a href="{{ route('users.index') }}" class="ml-2 underline">Cancel</a>
        @endif
    </form>

    {{-- The list --}}
    <table class="w-full text-left border">
        <thead>
            <tr class="border-b">
                <th class="p-2">ID</th>
                <th class="p-2">Name</th>
                <th class="p-2">Email</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $row)
                <tr class="border-b">
                    <td class="p-2">{{ $row->id }}</td>
                    <td class="p-2">{{ $row->name }}</td>
                    <td class="p-2">{{ $row->email }}</td>
                    <td class="p-2 flex gap-3">
                        <a href="{{ route('users.edit', $row) }}" class="underline">Edit</a>
                        <form method="POST" action="{{ route('users.destroy', $row) }}"
                              onsubmit="return confirm('Delete this user?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-2">No users yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
