<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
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
        <tbody id="student-table-body"></tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" class="btn" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" class="btn" disabled>
            Next
        </button>
    </div>

    <script>
        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearch = document.querySelector('#student-search');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const studentPageLabel = document.querySelector('#student-page');

        const studentDataUrl = @json(route('students.data'));
        const studentShowUrl = @json(route('students.show', ['student' => '__STUDENT_ID__']));
        const studentEditUrl = @json(route('students.edit', ['student' => '__STUDENT_ID__']));

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentSearchTimeout;
        let studentController = null;

        function renderStudents(students) {
            if (students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            students.forEach((student) => {
                const showUrl = studentShowUrl.replace('__STUDENT_ID__', student.id);
                const editUrl = studentEditUrl.replace('__STUDENT_ID__', student.id);

                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>
                        <td>
                            <a href="${showUrl}">View</a>
                            <a href="${editUrl}">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination() {
            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            studentPageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController !== null) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams({
                search: studentSearch.value,
                page: page,
            });

            try {
                const response = await fetch(`${studentDataUrl}?${params}`, {
                    headers: {
                        'Accept': 'application/json',
                    },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error('Unable to load students.');
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data.students);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination();
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">Unable to load students.</td>
                    </tr>
                `;
            }
        }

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
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>
</x-layouts.app>