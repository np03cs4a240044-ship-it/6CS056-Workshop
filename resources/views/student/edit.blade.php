<x-layouts.app title="Edit Student">

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Edit Student
            </h1>

            <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <x-students.form :student="$student" />

                <div class="flex flex-wrap gap-3 pt-4">
                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition cursor-pointer"
                    >
                        Update Student
                    </button>

                    <a
                        href="{{ route('students.show', $student) }}"
                        class="bg-gray-200 text-gray-700 px-5 py-2 rounded-md hover:bg-gray-300 transition"
                    >
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>

</x-layouts.app>