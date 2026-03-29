<x-layouts.app>
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('library.books.index') }}"
                    class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Books
                </a>
            </div>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">Create New Book</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Edit a libary book.
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <form method="POST" action="{{ route('library.books.update', $book) }}" class="p-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-6">
                    <!-- Name -->
                    <div>
                        <x-forms.input name="title" label="Book Title *" value="{{ old('title', $book->title) }}"
                            required />
                    </div>
                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Category
                        </label>
                        <select name="category" id="category"
                            class="w-full px-4 py-1.5 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" {{ old('category', $book->category) === $category ? 'selected' : '' }}>
                                    {{ ucfirst($category) }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Author -->
                    <div>
                        <x-forms.input name="author" label="Book Author *" value="{{ old('author', $book->author) }}"
                            required />
                    </div>
                

                    <!-- Publication year -->
                    <div>
                        <x-forms.input name="published_year" label="Publication Year *"
                            value="{{ old('published_year', $book->published_year) }}" required />
                    </div>

                    <!-- Quantity -->
                    <div>
                        <x-forms.input name="total_copies" label="Total Copies *"
                            value="{{ old('total_copies', $book->total_copies) }}" required />
                    </div>

                    <!-- Available quantity -->
                    <div>
                        <x-forms.input name="available_copies" label="Available Copies *"
                            value="{{ old('available_copies', $book->available_copies) }}" required />
                    </div>

                    <!-- Isbn -->
                    <div>
                        <x-forms.input name="isbn" label="ISBN *" value="{{ old('isbn', $book->isbn) }}" required />
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Description
                        </label>
                        <textarea name="description" id="description" rows="5"
                            class="w-full px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                {{ old('description') }}
                                            </textarea>
                    </div>
                </div>

                <!-- Form Actions -->
                <div
                    class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200 dark:border-gray-700 mt-6">
                    <a href="{{ route('library.books.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Create Book
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>