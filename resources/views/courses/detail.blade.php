
<x-layouts.app title="Course Details">

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Course Details
                </h1>

                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <div class="divide-y divide-gray-200">

                <div class="py-4">
                    <p class="text-sm text-gray-500">Course ID</p>
                    <p class="font-medium text-gray-800">{{ $course->id }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="font-medium text-gray-800">{{ $course->name }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-gray-800">{{ $course->description ?: 'No description available.' }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Duration</p>
                    <p class="font-medium text-gray-800">{{ $course->duration }} weeks</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Fee</p>
                    <p class="font-medium text-gray-800">{{ number_format($course->fee, 2) }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Difficulty</p>
                    <p class="font-medium text-gray-800">{{ $course->difficulty }}</p>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-6">

                <a href="{{ route('courses.edit', $course) }}"
                   class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                   class="bg-gray-200 text-gray-700 px-5 py-2 rounded-md hover:bg-gray-300 transition">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>