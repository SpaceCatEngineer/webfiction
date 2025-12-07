<x-layout>
    <x-slot:heading>
        Fictions
    </x-slot:heading>
    <ul>
        @foreach($fictions as $fiction)
            <li>
                <p><strong>{{ $fiction->name }}</strong></p>
                <p>Author: {{ $fiction->user->name }}</p>
                <a href="{{ route('fictions.show', $fiction->id) }}">View details</a>
            </li>
        @endforeach
    </ul>

    {{ $fictions->links() }}
</x-layout>
