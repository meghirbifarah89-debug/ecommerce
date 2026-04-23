@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')
<div class="max-w-md mx-auto px-4 py-20">
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <div class="mb-4">
            <svg class="w-16 h-16 text-blue-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
        </div>
        
        <h1 class="text-2xl font-bold mb-4">Verify Your Email Address</h1>
        <p class="text-gray-600 mb-6">
            Click the button below to verify your email address and access all features.
        </p>
        
        <form method="POST" action="{{ route('verification.verify') }}">
            @csrf
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Verify Email
            </button>
        </form>
        
        <div class="mt-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-gray-500 text-sm hover:text-gray-700">
                    Logout
                </button>
            </form>
        </div>
    </div>
</div>
@endsection