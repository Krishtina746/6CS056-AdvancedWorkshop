
<x-layout title="Course Details">

    <header class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
    </header>

    <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="mt-1 text-gray-900">{{ $course->description }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->fee }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Active</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Back to Courses
            </a>
        </div>
    </section>

</x-layout>
