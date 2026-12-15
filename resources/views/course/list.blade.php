<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage available courses.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
        >
            Create Course
        </a>
    </div>

    <section class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">
                Search Courses
            </label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm text-gray-700">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Duration</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $course->id }}</td>
                            <td class="px-4 py-3">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3">Rs. {{ number_format((float) $course->fee, 2) }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <a
                                    href="{{ route('courses.show', $course) }}"
                                    class="text-blue-700 hover:text-blue-900"
                                >View</a>
                                <a
                                    href="{{ route('courses.edit', $course) }}"
                                    class="ml-2 text-blue-700 hover:text-blue-900"
                                >Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        const searchUrl = @json(route('courses.search'));
        const showUrl = @json(route('courses.show', ['course' => '__COURSE_ID__']));
        const editUrl = @json(route('courses.edit', ['course' => '__COURSE_ID__']));
        const deleteUrl = @json(route('courses.destroy', ['course' => '__COURSE_ID__']));
        const csrfToken = @json(csrf_token());

        let searchTimeout;
        let courseController = null;

        function courseUrl(url, id) {
            return url.replace('__COURSE_ID__', id);
        }

        function buildTableRow(course) {
            return `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3">${course.id}</td>
                    <td class="px-4 py-3">${course.name}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.duration} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">${course.difficulty}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a class="text-blue-700 hover:text-blue-900" href="${courseUrl(showUrl, course.id)}">View</a>
                        <a class="ml-2 text-blue-700 hover:text-blue-900" href="${courseUrl(editUrl, course.id)}">Edit</a>

                        <form
                            action="${courseUrl(deleteUrl, course.id)}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button
                                type="submit"
                                class="ml-2 cursor-pointer rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700"
                            >
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(`${searchUrl}?${params}`, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error('Course search failed.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(buildTableRow)
                    .join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            Unable to load courses.
                        </td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });
    </script>
</x-layouts.app>