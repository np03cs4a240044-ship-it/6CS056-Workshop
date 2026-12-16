<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name or email..."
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

        <tbody id="student-results">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div id="student-pagination">
        <button id="student-prev" type="button">Previous</button>

        <span id="student-page"></span>

        <button id="student-next" type="button">Next</button>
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

                            results.innerHTML =
                                '<tr><td colspan="5">No students found.</td></tr>';

                        } else {

                            data.students.forEach(student => {

                                const id = encodeURIComponent(student.id);

                                results.innerHTML += `
                                    <tr>
                                        <td>${escapeHtml(student.id)}</td>
                                        <td>${escapeHtml(student.name)}</td>
                                        <td>${escapeHtml(student.email)}</td>
                                        <td>${escapeHtml(student.phone)}</td>

                                        <td>
                                            <a href="${showUrl.replace('STUDENT_ID', id)}">View</a>

                                            <a href="${editUrl.replace('STUDENT_ID', id)}">Edit</a>

                                            <form action="${deleteUrl.replace('STUDENT_ID', id)}"
                                                method="POST"
                                                style="display:inline"
                                                onsubmit="return confirm('Delete this student?')">

                                                <input type="hidden" name="_token" value="${csrfToken}">
                                                <input type="hidden" name="_method" value="DELETE">

                                                <button type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                `;
                            });
                        }

                        pageText.textContent =
                            `Page ${currentPage} of ${lastPage}`;

                        prevButton.disabled = currentPage <= 1;
                        nextButton.disabled = currentPage >= lastPage;

                    })

                    .catch(error => {
                        console.error(error);

                        results.innerHTML =
                            '<tr><td colspan="5">Error loading students.</td></tr>';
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