<x-layouts.app title="Courses">

    <div class="space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Courses</h1>
                <p class="text-gray-500 mt-1">Manage all available courses.</p>
            </div>

            <a href="{{ route('courses.create') }}"
               class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition text-center">
                + Create Course
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-lg border border-green-200 bg-green-50 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">

            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-2">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            >

        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Name</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Duration</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Fee</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Difficulty</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Active</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-200">

                        @forelse($courses as $course)

                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4 text-sm text-gray-600">{{ $course->id }}</td>
                                <td class="px-5 py-4 text-sm font-medium text-gray-800">{{ $course->name }}</td>
                                <td class="px-5 py-4 text-sm text-gray-600">{{ $course->duration }} weeks</td>
                                <td class="px-5 py-4 text-sm text-gray-600">{{ number_format($course->fee, 2) }}</td>
                                <td class="px-5 py-4 text-sm text-gray-600">{{ $course->difficulty }}</td>

                                <td class="px-5 py-4 text-sm">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $course->is_active ? 'Yes' : 'No' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-sm whitespace-nowrap">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="text-blue-600 hover:underline mr-2">View</a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="text-indigo-600 hover:underline mr-2">Edit</a>

                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>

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
                            results.innerHTML = `
                                <tr>
                                    <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                        No courses found.
                                    </td>
                                </tr>
                            `;
                            return;
                        }

                        courses.forEach(course => {

                            const id = encodeURIComponent(course.id);

                            results.innerHTML += `
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4 text-sm text-gray-600">${escapeHtml(course.id)}</td>
                                    <td class="px-5 py-4 text-sm font-medium text-gray-800">${escapeHtml(course.name)}</td>
                                    <td class="px-5 py-4 text-sm text-gray-600">${escapeHtml(course.duration)} weeks</td>
                                    <td class="px-5 py-4 text-sm text-gray-600">${Number(course.fee || 0).toFixed(2)}</td>
                                    <td class="px-5 py-4 text-sm text-gray-600">${escapeHtml(course.difficulty)}</td>

                                    <td class="px-5 py-4 text-sm">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium ${course.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'}">
                                            ${course.is_active ? 'Yes' : 'No'}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-sm whitespace-nowrap">
                                        <a class="text-blue-600 hover:underline mr-2"
                                           href="${showUrl.replace('COURSE_ID', id)}">View</a>

                                        <a class="text-indigo-600 hover:underline mr-2"
                                           href="${editUrl.replace('COURSE_ID', id)}">Edit</a>

                                        <form action="${deleteUrl.replace('COURSE_ID', id)}"
                                              method="POST"
                                              style="display:inline"
                                              onsubmit="return confirm('Delete this course?')">

                                            <input type="hidden" name="_token" value="${csrfToken}">
                                            <input type="hidden" name="_method" value="DELETE">

                                            <button type="submit"
                                                    class="text-red-600 hover:underline cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            `;
                        });

                    })

                    .catch(error => {

                        console.error(error);

                        results.innerHTML = `
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-red-600">
                                    Error loading courses.
                                </td>
                            </tr>
                        `;
                    });
            }

            searchInput.addEventListener('input', loadCourses);

            loadCourses();

        });
    </script>

</x-layouts.app>