<x-layout>
    <x-slot:heading>
        Create
    </x-slot:heading>
    <form action="{{ route('fictions.store') }}" method="POST">
        <!-- CSRF token for security -->
        @csrf

        <h2>Create a New Fiction</h2>

        <!-- fiction Name -->
        <label for="name">Fiction Name:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
        >

        <!-- fiction Rating -->
        <label for="rating">Rating (0-5):</label>
        <input
            type="number"
            id="rating"
            name="rating"
            value="{{ old('rating') }}"
            required
        >

        <!-- fiction Content -->
        <label for="content">Content:</label>
        <textarea
            rows="5"
            id="content"
            name="content"
            required
        >{{ old('content') }}</textarea>

        <label for="user_id">User id:</label>
        <input
            type="number"
            id="user_id"
            name="user_id"
            value="{{ old('user_id') }}"
            required
        >

        <button type="submit" class="btn mt-4">Create Fiction</button>

        <!-- validation errors -->
        @if($errors->any())
            <ul class="px-4 py-2 bg-red-100">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

    </form>
</x-layout>
