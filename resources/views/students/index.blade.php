@extends('components.layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="mb-1 text-2xl font-bold text-gray-900">Students</h1>
            <div class="text-sm text-gray-600">View, search and manage student records.</div>
        </div>
        <x-button :href="route('students.create')">+ Add Student</x-button>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="p-4 sm:p-6">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" class="block w-full min-h-11 rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" maxlength="255"
                placeholder="Search students...">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm text-gray-700">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">#</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Date of birth</th>
                        <th class="px-4 py-3 text-right font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students are loaded using the Fetch API --}}
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-6 flex items-center justify-center gap-3">
        <x-button type="button" id="student-previous" disabled variant="secondary">Previous</x-button>
        <span id="student-page">Page 1</span>
        <x-button type="button" id="student-next" disabled variant="secondary">Next</x-button>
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
            return `<tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">${message}</td></tr>`;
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
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">${student.id}</td>
                        <td class="px-4 py-3 min-w-48 font-medium wrap-anywhere text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${formatDate(student.date_of_birth)}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="flex justify-end gap-2">
                                <x-button href="${url}" variant="secondary" size="sm">View</x-button>
                                <x-button href="${url}/edit" size="sm">Edit</x-button>
                                <form action="${url}" method="POST"
                                    onsubmit="return confirm('Delete this student?');">
                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <x-button variant="danger" size="sm">Delete</x-button>
                                </form>
                            </div>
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
