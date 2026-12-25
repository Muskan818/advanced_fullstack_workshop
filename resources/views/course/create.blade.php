
@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <h1 class="page-heading">Create New Course</h1>
        <p class="page-subtitle">Add a new course to the Training Institute.</p>
    </div>

    <div class="content-card">
        @include('layouts.errors')

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="form-label">Course Name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter course name"
                       class="form-input">
            </div>

            <div>
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Describe the course"
                          class="form-input">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="duration" class="form-label">Duration (weeks)</label>
                    <input type="number" id="duration" name="duration"
                           value="{{ old('duration') }}"
                           placeholder="Duration"
                           class="form-input">
                </div>

                <div>
                    <label for="fee" class="form-label">Course Fee ($)</label>
                    <input type="number" step="0.01" id="fee" name="fee"
                           value="{{ old('fee') }}"
                           placeholder="Course fee"
                           class="form-input">
                </div>

                <div>
                    <label for="difficulty" class="form-label">Difficulty</label>
                    <select id="difficulty" name="difficulty" class="form-input">
                        @foreach(['Easy', 'Medium', 'Hard'] as $level)
                            <option value="{{ $level }}"
                                {{ old('difficulty', 'Easy') === $level ? 'selected' : '' }}>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-3 sm:pt-8">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           {{ old('is_active', true) ? 'checked' : '' }}
                           class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <label for="is_active" class="text-sm font-medium text-slate-700">
                        Active Course
                    </label>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-5 border-t border-slate-200">
                <a href="{{ route('courses.index') }}" class="btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn-primary">
                    Create Course
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
