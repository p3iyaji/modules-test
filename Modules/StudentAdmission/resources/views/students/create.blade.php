<x-layouts.app>
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('studentadmission.students.index') }}"
                    class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Students
                </a>
            </div>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">Enroll New Student</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Create a student record from an accepted application.
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <form method="POST" action="{{ route('studentadmission.students.store') }}" class="p-6">
                @csrf

                <div class="grid grid-cols-1 gap-6">
                    <!-- Application -->
                    <div>
                        <label for="application_id"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Application <span class="text-red-500">*</span>
                        </label>
                        <select name="application_id" id="application_id" required
                            class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm @error('application_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                            <option value="">Select an accepted application...</option>
                            @foreach($applications as $application)
                                <option value="{{ $application->id }}" {{ old('application_id', request('application_id')) == $application->id ? 'selected' : '' }}>
                                    {{ $application->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('application_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        @if($applications->isEmpty())
                            <p class="mt-1 text-sm text-yellow-600 dark:text-yellow-400">
                                No accepted applications available. Applications must be accepted before students can be
                                enrolled.
                            </p>
                        @endif
                    </div>

                    <!-- Expires At -->
                    <div>
                        <x-forms.input name="expires_at" type="date" label="Enrollment Expires At" after_or_equal:2025-01-01 00:00:00
                            value="{{ old('expires_at') }}" />
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Optional. Set when this enrollment
                            should expire.</p>
                    </div>

                    <!-- Accepted At -->
                    <div>
                        <x-forms.input name="accepted_at" type="datetime-local" label="Accepted At"
                            value="{{ old('accepted_at', now()->format('Y-m-d\TH:i')) }}" />
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">When the student was accepted into the
                            program.</p>
                    </div>

                    <!-- Rejected At (Hidden by default) -->
                    <div x-data="{ show: false }">
                        <div class="flex items-center mb-4">
                            <input type="checkbox" id="show_rejected" x-model="show"
                                class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                            <label for="show_rejected" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                Mark as rejected
                            </label>
                        </div>

                        <div x-show="show" x-transition class="mt-4">
                            <x-forms.input name="rejected_at" type="datetime-local" label="Rejected At"
                                value="{{ old('rejected_at') }}" />
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div
                    class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200 dark:border-gray-700 mt-6">
                    <a href="{{ route('studentadmission.students.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Enroll Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>