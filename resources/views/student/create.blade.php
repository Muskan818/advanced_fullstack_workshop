
@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <h1 class="page-heading">Register New Student</h1>
        <p class="page-subtitle">Add a new student to the Training Institute.</p>
    </div>

    <div class="content-card">
        @include('layouts.errors')

        <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter student's full name"
                       class="form-input">
            </div>

            <div>
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="student@example.com"
                       class="form-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" id="phone" name="phone"
                           value="{{ old('phone') }}"
                           placeholder="Enter phone number"
                           class="form-input">
                </div>

                <div>
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth"
                           value="{{ old('date_of_birth') }}"
                           class="form-input">
                </div>
            </div>

            <div>
                <label for="address" class="form-label">Address</label>
                <textarea id="address" name="address" rows="4"
                          placeholder="Enter student's address"
                          class="form-input">{{ old('address') }}</textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-5 border-t border-slate-200">
                <a href="{{ route('students.index') }}" class="btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn-primary">
                    Register Student
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
