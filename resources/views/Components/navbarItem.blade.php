@props(['current' => '/'])
 <!--current - the currently opened page(default value is the home page)-->
<a {{ $attributes }} href="{{ $current }}" class="text-black hover:bg-gray-600 rounded-md px-3 py-2 text-sm font-medium">{{ $slot }}</a>
