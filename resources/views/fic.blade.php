<x-layout>
    <x-slot:heading>
        Fiction
    </x-slot:heading>
    <h1><strong>{{ $fiction->name }}</strong></h1>
    <h1><strong>Author: </strong>{{ $fiction->user->name }}</h1>
    <h1>Fiction rating: {{ $fiction->rating }}</h1>
    <h1>Fiction content: {{ $fiction->content }}</h1>

    <form action="{{ route('fictions.destroy', $fiction->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn my-4">Delete fiction</button>
    </form>
</x-layout>
