
<x-layout title="Create Student">

    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
        @csrf

        <x-students.form :student="new \App\Models\Student()" />

        <div class="flex flex-col gap-3 pt-2 sm:flex-row">
            <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                Create Student
            </button>

            <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                Cancel
            </a>
        </div>
    </form>
    </section>

</x-layout>
