<x-layout>
    <x-slot:heading>
        Fiction
    </x-slot:heading>
    <div class="bg-gray-200 p-4 rounded">
        <h1><strong>{{ $fiction->name }}</strong></h1>
        <h1><strong>Author: </strong>{{ $fiction->user->name }}</h1>
        <h1><strong>Fiction rating: </strong>{{ $fiction->rating }}</h1>
        <h1>{{ $fiction->content }}</h1>
    </div>
    <form action="{{ route('fictions.destroy', $fiction->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="my-4 bg-red-500 text-red-950 rounded w-1/5 h-10">Delete fiction</button>
    </form>
</x-layout>
