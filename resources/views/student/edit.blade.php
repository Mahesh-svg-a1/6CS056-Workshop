<x-layouts.app title="Edit Student">
    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Student</h1>

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            <x-students.form :student="$student" />

            <div class="flex flex-wrap gap-3">
                <button
                    type="submit"
                    class="inline-flex cursor-pointer items-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    Update Student
                </button>

                <a
                    href="{{ route('students.show', $student) }}"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-100"
                >
                    Cancel
                </a>
            </div>
        </form>
    </section>
</x-layouts.app>