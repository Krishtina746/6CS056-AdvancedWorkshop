
<x-layout title="Courses">

    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage the courses offered by the institute.</p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Add Course
            </a>

            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Go to Students
            </a>
        </div>
    </header>

    <div class="mb-5">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 sm:max-w-md"
        >
    </div>

    <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3">ID</th>
                        <th class="whitespace-nowrap px-4 py-3">Name</th>
                        <th class="whitespace-nowrap px-4 py-3">Duration (weeks)</th>
                        <th class="whitespace-nowrap px-4 py-3">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3">Active</th>
                        <th class="whitespace-nowrap px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200 text-gray-700">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->fee }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                            <td class="whitespace-nowrap px-4 py-3">
                                <a href="{{ route('courses.show', $course) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">
                                    Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course) }}"
                                      method="POST"
                                      class="inline-form inline-flex"
                                      onsubmit="return confirm('Are you sure you want to delete this course?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="hover:bg-gray-50">
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script>
        const courseSearch = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');

        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

            const courseUrl = @json(route('courses.index'));
            const id = encodeURIComponent(course.id);

            return `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.fee)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="${courseUrl}/${id}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">
                            View
                        </a>

                        <a href="${courseUrl}/${id}/edit" class="mr-3 font-medium text-blue-600 hover:text-blue-800">
                            Edit
                        </a>

                        <form action="${courseUrl}/${id}"
                              method="POST"
                              class="inline-form inline-flex"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                            <input type="hidden"
                                   name="_token"
                                   value="${csrfToken}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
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

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?${params.toString()}`,
                    {
                        signal: courseController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to search courses');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    `;
                } else {
                    courseResults.innerHTML = courses
                        .map(buildTableRow)
                        .join('');
                }

            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-red-600">
                                Unable to load courses.
                            </td>
                        </tr>
                    `;
                }
            }
        }

        courseSearch.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            if (courseController) {
                courseController.abort();
            }

            searchTimeout = setTimeout(() => {
                searchCourses(courseSearch.value);
            }, 300);
        });
    </script>

</x-layout>
