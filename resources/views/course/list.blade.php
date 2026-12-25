
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="page-heading">Course Management</h1>
            <p class="page-subtitle">
                Manage, search and organize all available courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}" class="btn-primary">
            + Create New Course
        </a>

    </div>

    {{-- Course Table Card --}}
    <div class="content-card">

        {{-- Search --}}
        <div class="mb-6">
            <label for="course-search" class="form-label">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                class="form-input max-w-md"
                placeholder="Search by course name..."
            >
        </div>

        {{-- Responsive Table --}}
        <div class="overflow-x-auto">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course Name</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">

                    @forelse($courses as $course)

                    <tr>
                        <td>{{ $course->id }}</td>

                        <td class="font-semibold text-slate-800">
                            {{ $course->name }}
                        </td>

                        <td>{{ $course->duration }} weeks</td>

                        <td class="font-medium">
                            ${{ number_format($course->fee, 2) }}
                        </td>

                        <td>{{ $course->difficulty }}</td>

                        <td>
                            @if($course->is_active)
                                <span class="status-active">Active</span>
                            @else
                                <span class="status-inactive">Inactive</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap">

                            <a href="{{ route('courses.show', $course) }}"
                               class="action-link">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="action-link ml-2">
                                Edit
                            </a>

                            <form
                                action="{{ route('courses.destroy', $course) }}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this course?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-danger ml-2">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center py-8 text-slate-500">
                            No courses found.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- AJAX Course Search --}}
<script>

    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout = null;
    let courseController = null;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function buildTableRow(course) {

        const statusLabel = course.is_active
            ? '<span class="status-active">Active</span>'
            : '<span class="status-inactive">Inactive</span>';

        const id = encodeURIComponent(course.id);
        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content') ?? '';

        return `
            <tr>
                <td>${escapeHtml(course.id)}</td>

                <td class="font-semibold text-slate-800">
                    ${escapeHtml(course.name)}
                </td>

                <td>${escapeHtml(course.duration)} weeks</td>

                <td class="font-medium">
                    $${Number(course.fee).toFixed(2)}
                </td>

                <td>${escapeHtml(course.difficulty)}</td>

                <td>${statusLabel}</td>

                <td class="whitespace-nowrap">

                    <a href="/courses/${id}" class="action-link">
                        View
                    </a>

                    <a href="/courses/${id}/edit"
                       class="action-link ml-2">
                        Edit
                    </a>

                    <form
                        action="/courses/${id}"
                        method="POST"
                        class="inline"
                        onsubmit="return confirm('Are you sure you want to delete this course?')"
                    >
                        <input type="hidden" name="_token"
                               value="${escapeHtml(csrfToken)}">

                        <input type="hidden" name="_method"
                               value="DELETE">

                        <button type="submit" class="btn-danger ml-2">
                            Delete
                        </button>
                    </form>

                </td>
            </tr>
        `;
    }

    async function searchCourses(search) {

        if (courseController) {
            courseController.abort();
        }

        courseController = new AbortController();

        const params = new URLSearchParams();
        const term = search.trim();

        if (term !== '') {
            params.set('search', term);
        }

        const queryString = params.toString();

        const url = queryString
            ? `/courses/search?${queryString}`
            : '/courses/search';

        try {

            const response = await fetch(url, {
                signal: courseController.signal,

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error(`Request failed: ${response.status}`);
            }

            const courses = await response.json();

            if (!Array.isArray(courses) || courses.length === 0) {

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7"
                            class="text-center py-8 text-slate-500">
                            No courses found.
                        </td>
                    </tr>
                `;

                return;
            }

            courseResults.innerHTML =
                courses.map(buildTableRow).join('');

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error('Course search error:', error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7"
                        class="text-center py-8 text-red-600">
                        Unable to load courses. Please try again.
                    </td>
                </tr>
            `;
        }
    }

    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        const value = this.value;

        searchTimeout = setTimeout(() => {
            searchCourses(value);
        }, 300);

    });

</script>

@endsection
