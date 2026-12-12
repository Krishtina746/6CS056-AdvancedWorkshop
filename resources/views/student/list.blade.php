
<x-layout title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <div class="form-group" style="margin-top: 16px;">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        <button id="student-previous" class="btn" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button id="student-next" class="btn" disabled>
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                return;
            }

            studentTableBody.innerHTML = students.map(student => {
                const id = encodeURIComponent(student.id);

                return `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>

                        <td>
                            <a href="${studentUrl}/${id}">
                                View
                            </a>

                            <a href="${studentUrl}/${id}/edit">
                                Edit
                            </a>

                            <form action="${studentUrl}/${id}"
                                  method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">

                                <input type="hidden"
                                       name="_token"
                                       value="${csrfToken}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

                                <button type="submit" class="btn">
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
                            <td colspan="5">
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
