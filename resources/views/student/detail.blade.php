
<x-layout title="Student Details">

    <header class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
    </header>

    <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Email</p>
                <p class="mt-1 text-gray-900">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Phone</p>
                <p class="mt-1 text-gray-900">{{ $student->phone }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="mt-1 text-gray-900">{{ $student->address }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="mt-1 text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Age</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</p>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Back to Students
            </a>
        </div>
    </section>

</x-layout>
