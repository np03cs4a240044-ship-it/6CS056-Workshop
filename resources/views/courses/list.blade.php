<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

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

        <tbody id="course-results">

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
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('course-search');
            const results = document.getElementById('course-results');

            const showUrl = @json(route('courses.show', ['course' => 'COURSE_ID']));
            const editUrl = @json(route('courses.edit', ['course' => 'COURSE_ID']));
            const deleteUrl = @json(route('courses.destroy', ['course' => 'COURSE_ID']));
            const csrfToken = @json(csrf_token());

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function (char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[char];
                });
            }

            function loadCourses() {

                const params = new URLSearchParams({
                    search: searchInput.value
                });

                fetch(`{{ route('courses.search') }}?${params}`)

                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Could not load courses');
                        }

                        return response.json();
                    })

                    .then(courses => {

                        results.innerHTML = '';

                        if (courses.length === 0) {

                            results.innerHTML =
                                '<tr><td colspan="7">No courses found.</td></tr>';

                            return;
                        }

                        courses.forEach(course => {

                            const id = encodeURIComponent(course.id);

                            results.innerHTML += `
                                <tr>
                                    <td>${escapeHtml(course.id)}</td>
                                    <td>${escapeHtml(course.name)}</td>
                                    <td>${escapeHtml(course.duration)} weeks</td>
                                    <td>${Number(course.fee || 0).toFixed(2)}</td>
                                    <td>${escapeHtml(course.difficulty)}</td>
                                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                                    <td>
                                        <a href="${showUrl.replace('COURSE_ID', id)}">View</a>

                                        <a href="${editUrl.replace('COURSE_ID', id)}">Edit</a>

                                        <form action="${deleteUrl.replace('COURSE_ID', id)}"
                                            method="POST"
                                            style="display:inline"
                                            onsubmit="return confirm('Delete this course?')">

                                            <input type="hidden" name="_token" value="${csrfToken}">
                                            <input type="hidden" name="_method" value="DELETE">

                                            <button type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            `;
                        });

                    })

                    .catch(error => {

                        console.error(error);

                        results.innerHTML =
                            '<tr><td colspan="7">Error loading courses.</td></tr>';
                    });
            }

            searchInput.addEventListener('input', loadCourses);

            loadCourses();

        });
    </script>

</x-layouts.app>