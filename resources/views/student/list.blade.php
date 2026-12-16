<x-layouts.app title="Students">

    <div class="space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Students</h1>
                <p class="text-gray-500 mt-1">Manage all registered students.</p>
            </div>

            <a href="{{ route('students.create') }}"
               class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition text-center">
                + Create Student
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-lg border border-green-200 bg-green-50 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <label for="student-search" class="block text-sm font-medium text-gray-700 mb-2">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search by name or email..."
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
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Phone</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-results" class="divide-y divide-gray-200">
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                Loading students...
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>

        <div id="student-pagination"
             class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white border border-gray-200 rounded-xl p-4">

            <button id="student-prev"
                    type="button"
                    class="px-4 py-2 rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300 disabled:opacity-40 disabled:cursor-not-allowed">
                Previous
            </button>

            <span id="student-page" class="text-sm text-gray-600 font-medium"></span>

            <button id="student-next"
                    type="button"
                    class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-40 disabled:cursor-not-allowed">
                Next
            </button>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('student-search');
            const results = document.getElementById('student-results');
            const prevButton = document.getElementById('student-prev');
            const nextButton = document.getElementById('student-next');
            const pageText = document.getElementById('student-page');

            let currentPage = 1;
            let lastPage = 1;

            const showUrl = @json(route('students.show', ['student' => 'STUDENT_ID']));
            const editUrl = @json(route('students.edit', ['student' => 'STUDENT_ID']));
            const deleteUrl = @json(route('students.destroy', ['student' => 'STUDENT_ID']));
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

            function loadStudents() {

                const params = new URLSearchParams({
                    search: searchInput.value,
                    page: currentPage
                });

                fetch(`{{ route('students.data') }}?${params}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Could not load students');
                        }

                        return response.json();
                    })

                    .then(data => {

                        results.innerHTML = '';

                        currentPage = data.current_page;
                        lastPage = data.last_page;

                        if (data.students.length === 0) {

                            results.innerHTML = `
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                        No students found.
                                    </td>
                                </tr>
                            `;

                        } else {

                            data.students.forEach(student => {

                                const id = encodeURIComponent(student.id);

                                results.innerHTML += `
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-5 py-4 text-sm text-gray-600">${escapeHtml(student.id)}</td>
                                        <td class="px-5 py-4 text-sm font-medium text-gray-800">${escapeHtml(student.name)}</td>
                                        <td class="px-5 py-4 text-sm text-gray-600">${escapeHtml(student.email)}</td>
                                        <td class="px-5 py-4 text-sm text-gray-600">${escapeHtml(student.phone)}</td>

                                        <td class="px-5 py-4 text-sm whitespace-nowrap">
                                            <a class="text-blue-600 hover:underline mr-2"
                                               href="${showUrl.replace('STUDENT_ID', id)}">View</a>

                                            <a class="text-indigo-600 hover:underline mr-2"
                                               href="${editUrl.replace('STUDENT_ID', id)}">Edit</a>

                                            <form action="${deleteUrl.replace('STUDENT_ID', id)}"
                                                  method="POST"
                                                  style="display:inline"
                                                  onsubmit="return confirm('Delete this student?')">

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
                        }

                        pageText.textContent = `Page ${currentPage} of ${lastPage}`;

                        prevButton.disabled = currentPage <= 1;
                        nextButton.disabled = currentPage >= lastPage;

                    })

                    .catch(error => {
                        console.error(error);

                        results.innerHTML = `
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-red-600">
                                    Error loading students.
                                </td>
                            </tr>
                        `;
                    });
            }

            searchInput.addEventListener('input', function () {
                currentPage = 1;
                loadStudents();
            });

            prevButton.addEventListener('click', function () {
                if (currentPage > 1) {
                    currentPage--;
                    loadStudents();
                }
            });

            nextButton.addEventListener('click', function () {
                if (currentPage < lastPage) {
                    currentPage++;
                    loadStudents();
                }
            });

            loadStudents();

        });
    </script>

</x-layouts.app>