<x-layouts.app>
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('studentadmission.courses.show', $course) }}"
                    class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Course
                </a>
            </div>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">Edit Course</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Update the course details for {{ $course->name }}.
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <form method="POST" action="{{ route('studentadmission.courses.update', $course) }}" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    <!-- Name -->
                    <div>
                        <x-forms.input name="name" label="Course Name *" value="{{ old('name', $course->name) }}"
                            placeholder="e.g., Introduction to Computer Science" required />
                        @if($course->students->count() > 0)
                            <p class="mt-1 text-sm text-yellow-600 dark:text-yellow-400">
                                <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Note: This course has {{ $course->students->count() }} enrolled
                                {{ Str::plural('student', $course->students->count()) }}.
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Current Statistics -->
                @if($course->students->count() > 0)
                    <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                        <h3 class="text-sm font-medium text-blue-900 dark:text-blue-100 mb-2">Current Enrollment</h3>
                        <div class="text-sm text-blue-800 dark:text-blue-200">
                            <div class="flex items-center justify-between">
                                <span>Total Students:</span>
                                <span class="font-medium">{{ $course->students->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Active Students:</span>
                                <span
                                    class="font-medium">{{ $course->students->whereNotNull('accepted_at')->count() }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Form Actions -->
                <div
                    class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200 dark:border-gray-700 mt-6">
                    <a href="{{ route('studentadmission.courses.show', $course) }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Update Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>