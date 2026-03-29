<x-layouts.app>
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('library.loans.index') }}"
                    class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Loans
                </a>
            </div>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">Updating a Loan Record</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Update a library loan record.
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <form method="POST" action="{{ route('library.loans.update', $loan) }}" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">

                    <!-- Book -->
                    <div>
                        <label for="book_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Book
                        </label>
                        <select name="book_id" id="book_id"
                            class="w-full px-4 py-1.5 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" {{ old('book_id', $loan->book_id) == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- Student --}}
                    <div>
                        <label for="student_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Student
                        </label>
                        <select name="student_id" id="student_id"
                            class="w-full px-4 py-1.5 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" {{ old('student', $loan->student_id) === $student->id ? 'selected' : '' }}>
                                    {{ $student->application->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <span class="text-red-500">{{ $message }} </span>
                        @enderror
                    </div>
                    <!-- Loaned at -->
                    <div>
                        <x-forms.input type="datetime-local" name="loaned_at" label="Loaned at*"
                            after_or_equal:2025-01-01 00:00:00 value="{{ old('loaned_at', $loan->loaned_at) }}" />
                    </div>
                    {{-- Due at --}}
                    <div>
                        <x-forms.input type="datetime-local" name="due_at" label="Due at*"
                            value="{{ old('due_at', $loan->due_at) }}" />
                    </div>

                    {{-- Returned at --}}
                    <div>
                        <x-forms.input type="datetime-local" name="returned_at" label="Returned at"
                            value="{{ old('returned_at', $loan->returned_at) }}" />
                    </div>
                </div>

                <!-- Form Actions -->
                <div
                    class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200 dark:border-gray-700 mt-6">
                    <a href="{{ route('library.loans.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Create Loan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>