
<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.jsx')
</head>
 
<body class="bg-gray-100 text-gray-900 ">
  
<main class=" mx-15 ">
    @yield('content')
</main>

{{-- <footer class="bg-white shadow p-4 h-16 fixed bottom-0 left-0 w-full">
    <div class="container mx-auto text-center">
        <p>&copy; {{ date('Y') }} Task Manager. All rights reserved.</p>
    </div>
</footer> --}}

</body>

</html>