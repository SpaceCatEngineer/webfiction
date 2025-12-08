<x-layout>
    <x-slot:heading>
        Create
    </x-slot:heading>
    <form action="{{ route('fictions.store') }}" method="POST">
        <!-- CSRF token for security -->
        @csrf

        <h2><strong>Create a New Fiction!</strong></h2>

        <!-- fiction Name -->
        <div class="w-3/6 h-8 bg-blue-300">
        <label for="name" class=" align-middle ml-4">Fiction Name:</label>
        <input class="w-3/6 bg-blue-200 align-middle"
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
        >
        </div>

        <!-- fiction Rating -->
        <div class="w-3/6 h-8 bg-blue-300">
        <label for="rating" class=" align-middle ml-4">Rating (0-5):</label>
        <input class="w-3/6 bg-blue-200 align-middle"
            type="number"
            id="rating"
            name="rating"
            value="{{ old('rating') }}"
            required
        >
        </div>

        <!-- user_id -->
        <div class="w-3/6 h-8 bg-blue-300">
            <label for="user_id" class=" align-middle ml-4">User id:</label>
            <input  class="w-3/6 bg-blue-200 align-middle"
                    type="number"
                    id="user_id"
                    name="user_id"
                    value="{{ old('user_id') }}"
                    required
            >
        </div>

        <!-- fiction Content -->
        <div class="w-11/12 bg-blue-300">
        <label for="content" class=" align-top ml-4">Content:</label>
        <textarea class="w-11/12 bg-blue-200 align-middle"
            rows="20"
            id="content"
            name="content"
            required
        >{{ old('content') }}</textarea>
        </div>

        <button type="submit" class="bg-green-400 w-1/5 h-10 mt-4">Create Fiction</button>

        <!-- validation errors -->
        @if($errors->any())
            <ul class="px-4 py-2 bg-red-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

    </form>
</x-layout>
