@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
    </div>

    <div class="mb-3">
        <label for="student-search" class="form-label">Search Students</label>
        <input type="search" id="student-search" class="form-control" maxlength="255"
            placeholder="Search students...">
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Date of birth</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                {{-- Students are loaded using the Fetch API --}}
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="d-flex justify-content-center align-items-center gap-3">
        <button type="button" id="student-previous" class="btn btn-outline-secondary" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn btn-outline-secondary" disabled>Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();

            const search = document.querySelector('#student-search').value.trim();
            const params = new URLSearchParams(search ? { search, page } : { page });
            const tableBody = document.querySelector('#student-table-body');

            try {
                const response = await fetch(`{{ route('students.data', [], false) }}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();

                tableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                tableBody.innerHTML = studentMessageRow('Could not load students. Please try again.');
            }
        }

        function studentMessageRow(message) {
            return `<tr><td colspan="6" class="text-center text-muted">${message}</td></tr>`;
        }

        function formatDate(value) {
            return new Date(value).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                timeZone: 'UTC',
            });
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return studentMessageRow('No students found.');
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            return data.students.map((student) => {
                const url = `{{ route('students.index', [], false) }}/${student.id}`;

                return `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>${formatDate(student.date_of_birth)}</td>
                        <td class="text-end text-nowrap">
                            <a href="${url}" class="btn btn-sm btn-info">View</a>
                            <a href="${url}/edit" class="btn btn-sm btn-warning">Edit</a>
                            <form action="${url}" method="POST" class="d-inline"
                                onsubmit="return confirm('Delete this student?');">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            document.querySelector('#student-previous').disabled = currentStudentPage === 1;
            document.querySelector('#student-next').disabled = currentStudentPage === lastStudentPage;
            document.querySelector('#student-page').textContent = `Page ${currentStudentPage}`;
        }

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>
@endsection
