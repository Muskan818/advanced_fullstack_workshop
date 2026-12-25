
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="page-heading">Course Details</h1>
            <p class="page-subtitle">Complete information about this course.</p>
        </div>

        <a href="{{ route('courses.index') }}" class="btn-secondary">
            &larr; Back to Courses
        </a>
    </div>

    <div class="content-card">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-5 border-b border-slate-200">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $course->name }}</h2>
                <p class="text-sm text-slate-500 mt-1">Course ID: #{{ $course->id }}</p>
            </div>

            @if($course->is_active)
                <span class="status-active">Active</span>
            @else
                <span class="status-inactive">Inactive</span>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6">

            <div>
                <p class="text-sm text-slate-500">Course ID</p>
                <p class="mt-1 font-semibold text-slate-800">#{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Course Name</p>
                <p class="mt-1 font-semibold text-slate-800">{{ $course->name }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Duration</p>
                <p class="mt-1 font-semibold text-slate-800">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Course Fee</p>
                <p class="mt-1 font-semibold text-slate-800">${{ number_format($course->fee, 2) }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Difficulty</p>
                <p class="mt-1 font-semibold text-slate-800">{{ $course->difficulty }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Status</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                </p>
            </div>

        </div>

        <div class="pt-5 border-t border-slate-200">
            <p class="text-sm text-slate-500 mb-2">Description</p>
            <p class="text-slate-700 leading-relaxed whitespace-pre-line">
                {{ $course->description ?: 'No description available.' }}
            </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-6 pt-5 border-t border-slate-200">
            <a href="{{ route('courses.index') }}" class="btn-secondary">
                Back to Courses
            </a>

            <a href="{{ route('courses.edit', $course) }}" class="btn-primary">
                Edit Course
            </a>
        </div>

    </div>
</div>
@endsection
