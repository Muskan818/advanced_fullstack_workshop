
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="page-heading">Student Details</h1>
            <p class="page-subtitle">Complete information about this student.</p>
        </div>

        <a href="{{ route('students.index') }}" class="btn-secondary">
            &larr; Back to Students
        </a>
    </div>

    <div class="content-card">

        <div class="pb-5 border-b border-slate-200">
            <h2 class="text-xl font-bold text-slate-900">
                {{ $student->name }}
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Student ID: #{{ $student->id }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6">

            <div>
                <p class="text-sm text-slate-500">Student ID</p>
                <p class="mt-1 font-semibold text-slate-800">#{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Full Name</p>
                <p class="mt-1 font-semibold text-slate-800">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Email Address</p>
                <p class="mt-1 font-semibold text-slate-800 break-all">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Phone Number</p>
                <p class="mt-1 font-semibold text-slate-800">{{ $student->phone ?: 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Date of Birth</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $student->date_of_birth
                        ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y')
                        : 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Age</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

        </div>

        <div class="pt-5 border-t border-slate-200">
            <p class="text-sm text-slate-500 mb-2">Address</p>
            <p class="text-slate-700 leading-relaxed whitespace-pre-line">
                {{ $student->address ?: 'No address available.' }}
            </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-6 pt-5 border-t border-slate-200">
            <a href="{{ route('students.index') }}" class="btn-secondary">
                Back to Students
            </a>

            <a href="{{ route('students.edit', $student) }}" class="btn-primary">
                Edit Student
            </a>
        </div>

    </div>
</div>
@endsection
