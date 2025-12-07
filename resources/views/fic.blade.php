<x-layout>
    <x-slot:heading>
        Fiction
    </x-slot:heading>
    <h1>Fiction id: {{ $fiction->name }}</h1>
    <h1>Fiction rating: {{ $fiction->rating }}</h1>
    <h1>Fiction content: {{ $fiction->content }}</h1>
</x-layout>
