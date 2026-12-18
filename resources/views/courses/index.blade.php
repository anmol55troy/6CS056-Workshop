@extends('components.layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="mb-1 text-2xl font-bold text-gray-900">Courses</h1>
            <div class="text-sm text-gray-600">View, search and manage the courses on offer.</div>
        </div>
        <x-button :href="route('courses.create')">+ Add Course</x-button>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="p-4 sm:p-6">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" class="block w-full min-h-11 rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" maxlength="255"
                placeholder="Search by course name...">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm text-gray-700">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">#</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-right font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-3 min-w-48 font-medium wrap-anywhere text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }} wks</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block rounded-full px-2 py-1 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="flex justify-end gap-2">
                                    <x-button :href="route('courses.show', $course)" variant="secondary" size="sm">View</x-button>
                                    <x-button :href="route('courses.edit', $course)" size="sm">Edit</x-button>
                                    <form action="{{ route('courses.destroy', $course) }}" method="POST"
                                        onsubmit="return confirm('Delete this course?');">
                                        @csrf
                                        @method('DELETE')
                                        <x-button variant="danger" size="sm">Delete</x-button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="course-pagination" class="mt-6 overflow-x-auto">
        {{ $courses->links() }}
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const coursePagination = document.querySelector('#course-pagination');
        const initialCourseRows = courseResults.innerHTML;
        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            courseController?.abort();

            // An empty search restores the paginated list rendered by the server.
            if (search.trim() === '') {
                courseResults.innerHTML = initialCourseRows;
                coursePagination.hidden = false;
                return;
            }

            courseController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search', [], false) }}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : courseMessageRow('No courses found.');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseResults.innerHTML = courseMessageRow('Could not search courses. Please try again.');
            }

            coursePagination.hidden = true;
        }

        function courseMessageRow(message) {
            return `<tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">${message}</td></tr>`;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const url = `{{ route('courses.index', [], false) }}/${course.id}`;
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${course.id}</td>
                    <td class="px-4 py-3 min-w-48 font-medium wrap-anywhere text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${course.duration} wks</td>
                    <td class="px-4 py-3 whitespace-nowrap">${fee}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-block rounded-full px-2 py-1 text-xs font-medium ${course.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700'}">
                            ${course.is_active ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="flex justify-end gap-2">
                            <x-button href="${url}" variant="secondary" size="sm">View</x-button>
                            <x-button href="${url}/edit" size="sm">Edit</x-button>
                            <form action="${url}" method="POST"
                                onsubmit="return confirm('Delete this course?');">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <x-button variant="danger" size="sm">Delete</x-button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
@endsection
