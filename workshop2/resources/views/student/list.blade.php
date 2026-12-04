
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Add Student
    </a>

    <br><br>

    <label for="student-search">Search Students</label>

    <input
        type="search"
        id="student-search"
        placeholder="Search by student name..."
        autocomplete="off"
        style="padding: 8px; width: 300px; margin: 10px 0;"
    >

    <p id="student-status">Loading students...</p>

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
            <!-- Students will be loaded using Fetch API -->
        </tbody>
    </table>

    <br>

    <div style="display: flex; align-items: center; gap: 15px;">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        let studentSearchTimeout;
        let studentController = null;

        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentStatus = document.querySelector('#student-status');

        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            return data.students.map(student => `
                <tr>
                    <td>${escapeHTML(student.id)}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>
                    <td>
                        <a href="/students/${encodeURIComponent(student.id)}">
                            View
                        </a>

                        <a href="/students/${encodeURIComponent(student.id)}/edit">
                            Edit
                        </a>

                        <form
                            action="/students/${encodeURIComponent(student.id)}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to delete this student?')"
                        >
                            <input
                                type="hidden"
                                name="_token"
                                value="{{ csrf_token() }}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE"
                            >

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage === lastPage;

            pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
        }

        async function loadStudents(page = 1) {

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            studentStatus.textContent = 'Loading students...';

            const search = studentSearch.value;

            const url = new URL(
                '{{ route("students.data") }}',
                window.location.origin
            );

            url.searchParams.set('page', page);
            url.searchParams.set('search', search);

            try {
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Unable to load students.');
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                studentTableBody.innerHTML = renderStudents(data);

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

                studentStatus.textContent =
                    `${data.students.length} student(s) displayed.`;

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                studentStatus.textContent =
                    'Something went wrong. Please try again.';

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">
                            Unable to load students.
                        </td>
                    </tr>
                `;

                console.error(error);
            }
        }

        // Debounced student search
        studentSearch.addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);

        });

        // Next page
        nextButton.addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }

        });

        // Previous page
        previousButton.addEventListener('click', function () {

            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }

        });

        // Load first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>

</x-layouts.app>
