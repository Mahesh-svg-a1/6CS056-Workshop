<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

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
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>Rs. {{ number_format((float) $course->fee, 2) }}</td>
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
            <tr>
                <td>${course.id}</td>
                <td>${course.name}</td>
                <td>${course.duration} weeks</td>
                <td>${Number(course.fee).toFixed(2)}</td>
                <td>${course.difficulty}</td>
                <td>${course.is_active ? 'Yes' : 'No'}</td>
                <td>
                    <a href="${courseUrl(showUrl, course.id)}">View</a>
                    <a href="${courseUrl(editUrl, course.id)}">Edit</a>

                    <form
                        action="${courseUrl(deleteUrl, course.id)}"
                        method="POST"
                        class="inline-form"
                        onsubmit="return confirm('Are you sure you want to delete this record?')"
                    >
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn">Delete</button>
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
                        <td colspan="7">No courses found.</td>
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
                    <td colspan="7">Unable to load courses.</td>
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
