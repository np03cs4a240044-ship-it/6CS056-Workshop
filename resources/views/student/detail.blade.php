
<x-layouts.app title="Student Details">

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Student Details
            </h1>

            <div class="divide-y divide-gray-200">

                <div class="py-4">
                    <p class="text-sm text-gray-500">Student ID</p>
                    <p class="font-medium text-gray-800">{{ $student->id }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="font-medium text-gray-800">{{ $student->name }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-medium text-gray-800">{{ $student->email }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="font-medium text-gray-800">{{ $student->phone ?: 'Not available' }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Address</p>
                    <p class="font-medium text-gray-800">{{ $student->address ?: 'Not available' }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Date of Birth</p>
                    <p class="font-medium text-gray-800">
                        {{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}
                    </p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-gray-500">Age</p>
                    <p class="font-medium text-gray-800">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-6">

                <a href="{{ route('students.edit', $student) }}"
                   class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="bg-gray-200 text-gray-700 px-5 py-2 rounded-md hover:bg-gray-300 transition">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>