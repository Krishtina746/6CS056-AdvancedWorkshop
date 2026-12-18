<x-layout title="Students">

    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Search and manage student records.</p>
        </div>

        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Add Student
        </a>
    </header>

    <div class="mb-5">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 sm:max-w-md"
        >
    </div>

    <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3">ID</th>
                        <th class="whitespace-nowrap px-4 py-3">Name</th>
                        <th class="whitespace-nowrap px-4 py-3">Email</th>
                        <th class="whitespace-nowrap px-4 py-3">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200 text-gray-700">
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-4 flex flex-wrap items-center justify-center gap-3 sm:justify-end">
        <button id="student-previous" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Previous
        </button>

        <span id="student-page" class="text-sm text-gray-600">Page 1</span>

        <button id="student-next" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Next
        </button>
    </div>

    <script>
        const studentSearch = document.getElementById('student-search');
        const studentTableBody = document.getElementById('student-table-body');

        const previousButton = document.getElementById('student-previous');
        const nextButton = document.getElementById('student-next');
        const pageLabel = document.getElementById('student-page');

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let searchTimeout;

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function renderStudents(students) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

            const studentUrl = @json(route('students.index'));

            if (students.length === 0) {
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                    </tr>
                `;

                return;
            }

            studentTableBody.innerHTML = students.map(student => {
                const id = encodeURIComponent(student.id);

                return `
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.id)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>

                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="${studentUrl}/${id}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">
                                View
                            </a>

                            <a href="${studentUrl}/${id}/edit" class="mr-3 font-medium text-blue-600 hover:text-blue-800">
                                Edit
                            </a>

                            <form action="${studentUrl}/${id}"
                                  method="POST"
                                  class="inline-form inline-flex"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">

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
            }).join('');
        }

        function updatePagination() {
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;

            nextButton.disabled =
                currentStudentPage >= lastStudentPage;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams({
                search: studentSearch.value,
                page: page
            });

            previousButton.disabled = true;
            nextButton.disabled = true;

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params.toString()}`,
                    {
                        signal: studentController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students');
                }

                const data = await response.json();

                renderStudents(data.students);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updatePagination();

            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);

                    studentTableBody.innerHTML = `
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-red-600">
                                Unable to load students.
                            </td>
                        </tr>
                    `;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        studentSearch.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            if (studentController) {
                studentController.abort();
            }

            previousButton.disabled = true;
            nextButton.disabled = true;

            searchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>

</x-layout>
