<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
@yield('title','Portal Admin Masjid')
</title>


<script src="https://cdn.tailwindcss.com"></script>


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

@vite(['resources/css/app.css', 'resources/js/app.js'])


</head>


<body class="bg-gray-50">


<div class="flex h-screen overflow-hidden">


    @include('Admin.partials.sidebar')


    <div class="flex-1 flex flex-col overflow-y-auto">


        @include('Admin.partials.header')


        <main class="p-8">

            @yield('content')

        </main>


    </div>


</div>


</body>

</html>