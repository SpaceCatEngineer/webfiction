<!doctype html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full">
<!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
<!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script> -->
<!--
  This example requires updating your template:

  ```
  <html class="h-full bg-gray-900">
  <body class="h-full">
  ```
-->
@if(session('success'))
    <div id="flash" class="p-4 text-center bg-green-50 text-green-500 font-bold">
        {{ session('success') }}
    </div>
@endif


<div class="ml-10 flex items-baseline space-x-4">
    <x-navbarItem current="{{ route('home') }}">Home</x-navbarItem>
    <x-navbarItem current="about">About</x-navbarItem>
    <x-navbarItem current="{{ route('fictions.index') }}">Fictions</x-navbarItem>
    <x-navbarItem current="{{ route('fictions.create') }}">Create Fiction</x-navbarItem>
</div>

{{ $slot }}
</body>
</html>
