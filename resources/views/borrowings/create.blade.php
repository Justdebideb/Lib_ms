<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Borrowing') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Create New Borrowing</h1>
                <p class="mt-1 text-sm text-gray-600">Record a new book borrowing transaction</p>
            </div>
            <a href="{{ route('borrowings.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg text-sm font-medium hover:bg-gray-700 transition-colors">
                Back to Borrowings
            </a>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form action="{{ route('borrowings.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Member Selection -->
                <div>
                    <label for="member_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Member <span class="text-red-500">*</span>
                    </label>
                    <select id="member_id" name="member_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select a member</option>
                        @if(isset($members))
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                            @endforeach
                        @endif
                    </select>
                    @error('member_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Book Selection -->
                <div>
                    <label for="book_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Book <span class="text-red-500">*</span>
                    </label>
                    <select id="book_id" name="book_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select a book</option>
                        @if(isset($books))
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" data-available="{{ $book->available_copies }}">{{ $book->title }} by {{ $book->author?->name ?? 'Unknown Author' }} ({{ $book->available_copies }} available)</option>
                            @endforeach
                        @endif
                    </select>
                    @error('book_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Number of Copies -->
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                        Number of Copies <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="mt-1 text-sm text-gray-500">Maximum available copies will be shown when you select a book</p>
                    @error('quantity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Borrowed Date -->
                <div>
                    <label for="borrowed_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Borrowed Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="borrowed_date" name="borrowed_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('borrowed_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Due Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="due_date" name="due_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('due_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fine Amount (Optional) -->
                <div>
                    <label for="fine_amount" class="block text-sm font-medium text-gray-700 mb-2">
                        Fine Amount (Optional)
                    </label>
                    <input type="number" id="fine_amount" name="fine_amount" step="0.01" min="0" placeholder="0.00" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('fine_amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('borrowings.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        Create Borrowing
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Set minimum due date to tomorrow
        document.addEventListener('DOMContentLoaded', function() {
            const borrowedDateInput = document.getElementById('borrowed_date');
            const dueDateInput = document.getElementById('due_date');
            const bookSelect = document.getElementById('book_id');
            const quantityInput = document.getElementById('quantity');

            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);

            borrowedDateInput.max = today.toISOString().split('T')[0];
            dueDateInput.min = tomorrow.toISOString().split('T')[0];

            // Update due date minimum when borrowed date changes
            borrowedDateInput.addEventListener('change', function() {
                const borrowedDate = new Date(this.value);
                const minDueDate = new Date(borrowedDate);
                minDueDate.setDate(minDueDate.getDate() + 1);
                dueDateInput.min = minDueDate.toISOString().split('T')[0];
            });

            // Update quantity max when book selection changes
            bookSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const availableCopies = parseInt(selectedOption.getAttribute('data-available'));

                if (availableCopies) {
                    quantityInput.max = availableCopies;
                    quantityInput.placeholder = `Max: ${availableCopies} copies`;

                    // Reset quantity if it exceeds available copies
                    if (parseInt(quantityInput.value) > availableCopies) {
                        quantityInput.value = 1;
                    }
                } else {
                    quantityInput.max = 1;
                    quantityInput.placeholder = 'Select a book first';
                }
            });

            // Validate quantity input
            quantityInput.addEventListener('input', function() {
                const max = parseInt(this.max);
                const value = parseInt(this.value);

                if (value > max) {
                    this.value = max;
                }
            });
        });
    </script>
</x-app-layout>
