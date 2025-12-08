<x-layout>
    <x-slot:heading>
        Fictions
    </x-slot:heading>
    <ul role="list" class="divide-y divide-white/5">
        @foreach($fictions as $fiction)
            <li class="flex justify-between gap-x-6 py-5">
                <div class="flex w-1/2 h-14 gap-x-4 bg-blue-200 rounded">
                    <p class="ml-4 content-center"><strong>{{ $fiction->name }}</strong></p>
                    <p class="ml-4 content-center">Author: {{ $fiction->user->name }}</p>
                    <a class="text-gray-600 ml-4 content-center bg-blue-300 mt-4 mb-4 rounded" href="{{ route('fictions.show', $fiction->id) }}">View details</a>
                </div>
            </li>
        @endforeach
    </ul>

    {{ $fictions->links() }}
</x-layout>
