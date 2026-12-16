<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Main Layout</title>
    @vite(['resources/css/app.css', 'resources/css/app.js'])
</head>
<body class = "bg-gray-200">
     <div class = "h-16 m-w-full mb-2">
        @include ('navbar')
    </div>
    <div class = "w-[90%] mx-auto">
        @yield ('content')
    </div>
</body>
</html>