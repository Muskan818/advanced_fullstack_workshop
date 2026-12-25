
@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-heading">Student Management</h1>
            <p class="page-subtitle">
                Manage, search and organize registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}" class="btn-primary">
            + Register New Student
        </a>
    </div>

    {{-- Student Table --}}
    <div class="content-card">

        <div class="mb-6">
            <label for="student-search" class="form-label">
                Search Students
            </label>

            <input type="search"
                   id="student-search"
                   placeholder="Search students..."
                   class="form-input max-w-md">
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div id="student-pagination"
             class="flex flex-wrap items-center justify-between gap-3 mt-6 pt-5 border-t border-slate-200">

            <span id="student-page" class="text-sm text-slate-600">
                Page 1
            </span>

            <div class="flex gap-2">
                <button type="button"
                        id="student-previous"
                        disabled
                        class="btn-secondary disabled:opacity-50 disabled:cursor-not-allowed">
                    Previous
                </button>

                <button type="button"
                        id="student-next"
                        class="btn-secondary disabled:opacity-50 disabled:cursor-not-allowed">
                    Next
                </button>
            </div>
        </div>

    </div>
</div>

<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout = null;

const studentSearchInput = document.querySelector('#student-search');
const studentTableBody = document.querySelector('#student-table-body');
const previousButton = document.querySelector('#student-previous');
const nextButton = document.querySelector('#student-next');
const pageLabel = document.querySelector('#student-page');

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function renderStudents(data) {
    if (!Array.isArray(data.students) || data.students.length === 0) {
        return `
            <tr>
                <td colspan="5" class="text-center py-8 text-slate-500">
                    No students found.
                </td>
            </tr>
        `;
    }

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content') ?? '';

    return data.students.map(student => {
        const id = encodeURIComponent(student.id);

        return `
            <tr>
                <td>${escapeHtml(student.id)}</td>

                <td class="font-semibold text-slate-800">
                    ${escapeHtml(student.name)}
                </td>

                <td>${escapeHtml(student.email)}</td>

                <td>${escapeHtml(student.phone || 'N/A')}</td>

                <td class="whitespace-nowrap">
                    <a href="/students/${id}" class="action-link">
                        View
                    </a>

                    <a href="/students/${id}/edit"
                       class="action-link ml-2">
                        Edit
                    </a>

                    <form action="/students/${id}"
                          method="POST"
                          class="inline"
                          onsubmit="return confirm('Are you sure you want to delete this student?')">

                        <input type="hidden"
                               name="_token"
                               value="${escapeHtml(csrfToken)}">

                        <input type="hidden"
                               name="_method"
                               value="DELETE">

                        <button type="submit" class="btn-danger ml-2">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        `;
    }).join('');
}

function updateStudentPagination(currentPage, lastPage) {
    previousButton.disabled = currentPage <= 1;
    nextButton.disabled = currentPage >= lastPage;

    pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
}

async function loadStudents(page = 1) {
    if (studentController) {
        studentController.abort();
    }

    studentController = new AbortController();

    const search = studentSearchInput.value.trim();

    const params = new URLSearchParams({
        page: String(page)
    });

    if (search !== '') {
        params.set('search', search);
    }

    const url = `/students/data?${params.toString()}`;

    try {
        const response = await fetch(url, {
            signal: studentController.signal,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }

        const data = await response.json();

        studentTableBody.innerHTML = renderStudents(data);

        currentStudentPage = Number(data.current_page) || 1;
        lastStudentPage = Number(data.last_page) || 1;

        updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        );

    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        console.error('Failed to load students:', error);

        studentTableBody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center py-8 text-red-600">
                    Unable to load students. Please try again.
                </td>
            </tr>
        `;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    loadStudents(1);
});

nextButton.addEventListener('click', function () {
    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }
});

previousButton.addEventListener('click', function () {
    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }
});

studentSearchInput.addEventListener('input', function () {
    clearTimeout(studentSearchTimeout);

    studentSearchTimeout = setTimeout(() => {
        loadStudents(1);
    }, 300);
});
</script>
@endsection
