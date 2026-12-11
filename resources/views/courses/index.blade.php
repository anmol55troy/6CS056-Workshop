@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Add Course</a>
    </div>

    <div class="mb-3">
        <label for="course-search" class="form-label">Search Courses</label>
        <input type="search" id="course-search" class="form-control" maxlength="255"
            placeholder="Search by course name...">
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} wks</td>
                        <td>{{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>
                            
                            <form action="{{ route('courses.destroy', $course) }}" method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Delete this course?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="course-pagination">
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
            return `<tr><td colspan="7" class="text-center text-muted">${message}</td></tr>`;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const url = `{{ route('courses.index', [], false) }}/${course.id}`;
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} wks</td>
                    <td>${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>
                        <span class="badge ${course.is_active ? 'bg-success' : 'bg-secondary'}">
                            ${course.is_active ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="${url}" class="btn btn-sm btn-info">View</a>
                        <a href="${url}/edit" class="btn btn-sm btn-warning">Edit</a>
                        <form action="${url}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete this course?');">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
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
