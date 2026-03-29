<x-layouts.app>
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('exams.grades.show', $grade) }}"
                    class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Grade
                </a>
            </div>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">Edit Grade</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Update the student's grade for this exam.
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <form method="POST" action="{{ route('exams.grades.update', $grade) }}" class="p-6"
                x-data="{ formSubmitted: false }" @submit="formSubmitted = true">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    <!-- Exam -->
                    <div>
                        <label for="exam_id"
                            class="block ml-1 text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Exam
                        </label>
                        <select name="exam_id" id="exam_id"
                            class="w-full px-4 py-1.5 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select an exam</option>
                            @foreach($exams as $exam)
                                <option value="{{ $exam->id }}" {{ (old('exam_id', $grade->exam_id) == $exam->id) ? 'selected' : '' }}>
                                    {{ $exam->course->name }} - {{ $exam->teacher->name }}
                                    ({{ $exam->exam_date_time->format('M d, Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('exam_id')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Student -->
                    <div>
                        <label for="student_id"
                            class="block ml-1 text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Student
                        </label>
                        <select name="student_id" id="student_id"
                            class="w-full px-4 py-1.5 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select a student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ (old('student_id', $grade->student_id) == $student->id) ? 'selected' : '' }}>
                                    {{ $student->application->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Grade -->
                    <x-forms.input label="Grade (%)" name="grade" type="number" :value="old('grade', $grade->grade)"
                        placeholder="Enter grade (0-100)" step="0.01" min="0" max="100" required />
                </div>

                <!-- Form Actions -->
                <div class="mt-8 flex items-center justify-end gap-4">
                    <a href="{{ route('exams.grades.show', $grade) }}"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200">
                        Cancel
                    </a>
                    <button type="submit" x-bind:disabled="formSubmitted"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-colors duration-200">
                        <span x-show="!formSubmitted">Update Grade</span>
                        <span x-show="formSubmitted" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Updating...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>