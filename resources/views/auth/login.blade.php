@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="max-w-md mx-auto mt-6 sm:mt-12">

    <div class="content-card">

        <div class="text-center mb-8">
            <div class="w-14 h-14 bg-indigo-100 text-indigo-700 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                TI
            </div>

            <h1 class="text-2xl font-bold text-slate-900">
                Welcome Back
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Login to access your Training Institute account.
            </p>
        </div>

        @include('layouts.errors')

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="form-label">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    class="form-input"
                    required
                >
            </div>

            <div>
                <label for="password" class="form-label">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    class="form-input"
                    required
                >
            </div>

            <button type="submit" class="btn-primary w-full">
                Login to Account
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center">

            <p class="text-sm text-slate-600">
                Don't have an account?

                <a href="{{ route('register') }}"
                   class="text-indigo-600 font-semibold hover:text-indigo-800">
                    Register here
                </a>
            </p>

        </div>

    </div>

</div>

@endsection