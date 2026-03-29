<x-layouts.app>
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('studentadmission.students.show', $student) }}"
                    class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Student
                </a>
            </div>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">Edit Student</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Update enrollment details for {{ $student->application->name }}.
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <form method="POST" action="{{ route('studentadmission.students.update', $student) }}" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    <!-- Application (Read-only) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Application
                        </label>
                        <div class="block w-full rounded-md border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-gray-100">
                            {{ $student->application->name }}
                        </div>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">The linked application cannot be changed.</p>
                    </div>

                    <!-- Expires At -->
                    <div>
                        <x-forms.input 
                            name="expires_at" 
                            type="date"
                            label="Enrollment Expires At" 
                            value="{{ old('expires_at', $student->expires_at?->format('Y-m-d')) }}"
                        />
                    </div>

                    <!-- Accepted At -->
                    <div>
                        <x-forms.input 
                            name="accepted_at" 
                            type="datetime-local"
                            label="Accepted At" 
                            value="{{ old('accepted_at', $student->accepted_at?->format('Y-m-d\TH:i')) }}"
                        />
                    </div>

                    <!-- Rejected At -->
                    <div>
                        <x-forms.input 
                            name="rejected_at" 
                            type="datetime-local"
                            label="Rejected At" 
                            value="{{ old('rejected_at', $student->rejected_at?->format('Y-m-d\TH:i')) }}"
                        />
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Leave blank to clear rejection status.</p>
                    </div>

                    <!-- Course Enrollments -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                            Course Enrollments
                        </label>
                        <div class="space-y-2 max-h-48 overflow-y-auto border border-gray-200 dark:border-gray-600 rounded-md p-3">
                            @foreach($availableCourses as $course)
                                <label class="flex items-center">
                                    <input type="checkbox" name="courses[]" value="{{ $course->id }}"
                                        {{ in_array($course->id, old('courses', $student->courses->pluck('id')->toArray())) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-900 dark:text-gray-100">{{ $course->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('courses')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Select the courses this student should be enrolled in.</p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200 dark:border-gray-700 mt-6">
                    <a href="{{ route('studentadmission.students.show', $student) }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Update Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>