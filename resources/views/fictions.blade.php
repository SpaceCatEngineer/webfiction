<x-layout>
    <x-slot:heading>
        Fictions
    </x-slot:heading>
    <h1><strong>Hello fictions!</strong></h1>
    <ul>
        @foreach($fictions as $fiction)
            <li>
                <p>{{ $fiction['name'] }}</p>
                <a href="/fictions/{{ $fiction['id'] }}">View details</a>
            </li>
        @endforeach
    </ul>
</x-layout>
