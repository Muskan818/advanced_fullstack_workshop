@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="max-w-lg mx-auto mt-6 sm:mt-10">

    <div class="content-card">

        <div class="text-center mb-8">

            <div class="w-14 h-14 bg-indigo-100 text-indigo-700 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                TI
            </div>

            <h1 class="text-2xl font-bold text-slate-900">
                Create Your Account
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Join the Training Institute management system.
            </p>

        </div>

        @include('layouts.errors')

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="form-label">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your full name"
                    class="form-input"
                    required
                >
            </div>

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
                    placeholder="Create a password"
                    class="form-input"
                    required
                >
            </div>

            <div>
                <label for="password_confirmation" class="form-label">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    class="form-input"
                    required
                >
            </div>

            <button type="submit" class="btn-primary w-full">
                Create Account
            </button>

        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center">

            <p class="text-sm text-slate-600">
                Already have an account?

                <a href="{{ route('login') }}"
                   class="text-indigo-600 font-semibold hover:text-indigo-800">
                    Login here
                </a>
            </p>

        </div>

    </div>

</div>

@endsection