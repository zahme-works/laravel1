@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <h1 class="text-3xl font-bold mb-4">
        Contact Page
    </h1>

    <form action="#" method="POST" class="max-w-md space-y-3">
        @csrf

        <div>
            <label for="name" class="block mb-1">
                Name
            </label>

            <input
                id="name"
                name="name"
                type="text"
                class="w-full border rounded p-2"
            >
        </div>

        <div>
            <label for="email" class="block mb-1">
                Email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                class="w-full border rounded p-2"
            >
        </div>

        <div>
            <label for="message" class="block mb-1">
                Message
            </label>

            <textarea
                id="message"
                name="message"
                class="w-full border rounded p-2"
            ></textarea>
        </div>

        <button
            type="submit"
            class="bg-blue-700 text-white rounded px-4 py-2"
        >
            Send
        </button>
    </form>
@endsection