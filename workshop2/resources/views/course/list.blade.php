<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    <br><br>

    <input
        type="text"
        id="courseSearch"
        placeholder="Search courses by name..."
        autocomplete="off"
        style="padding: 8px; width: 300px; margin-bottom: 15px;"
    >

    <p id="searchStatus"></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="courseTableBody">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchInput = document.getElementById('courseSearch');
        const tableBody = document.getElementById('courseTableBody');
        const searchStatus = document.getElementById('searchStatus');

        let debounceTimer;
        let controller;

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

        function displayCourses(courses) {
            if (courses.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                `;
                return;
            }

            tableBody.innerHTML = courses.map(course => `
                <tr>
                    <td>${escapeHTML(course.id)}</td>
                    <td>${escapeHTML(course.name)}</td>
                    <td>${escapeHTML(course.duration)} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHTML(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${encodeURIComponent(course.id)}">View</a>
                        <a href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a>
                        <form method="POST"
                              action="/courses/${encodeURIComponent(course.id)}"
                              style="display:inline;">
                            <input type="hidden" name="_token"
                                value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit"
                                onclick="return confirm('Are you sure you want to delete this course?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        async function searchCourses() {
            const search = searchInput.value;

            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            searchStatus.textContent = 'Searching...';

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?search=${encodeURIComponent(search)}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to search courses.');
                }

                const courses = await response.json();

                displayCourses(courses);
                searchStatus.textContent = `${courses.length} course(s) found.`;

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                searchStatus.textContent = 'Something went wrong. Please try again.';
                console.error(error);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);

            debounceTimer = setTimeout(searchCourses, 300);
        });
    </script>

</x-layouts.app>
