<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage student records.</p>
        </div>

        <a
            href="{{ route('students.create') }}"
            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
        >
            Create Student
        </a>
    </div>

    <section class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">
                Search Students
            </label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm text-gray-700">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-gray-200 p-4">
            <button
                type="button"
                id="student-previous"
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
                disabled
            >
                Previous
            </button>

            <span id="student-page" class="text-sm text-gray-600">Page 1</span>

            <button
                type="button"
                id="student-next"
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
                disabled
            >
                Next
            </button>
        </div>
    </section>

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
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            students.forEach((student) => {
                const showUrl = studentShowUrl.replace('__STUDENT_ID__', student.id);
                const editUrl = studentEditUrl.replace('__STUDENT_ID__', student.id);

                studentTableRows += `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3">${student.id}</td>
                        <td class="px-4 py-3">${student.name}</td>
                        <td class="px-4 py-3">${student.email}</td>
                        <td class="px-4 py-3">${student.phone}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <a class="text-blue-700 hover:text-blue-900" href="${showUrl}">View</a>
                            <a class="ml-2 text-blue-700 hover:text-blue-900" href="${editUrl}">Edit</a>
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
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Unable to load students.
                        </td>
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