{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Home Page</h1>
    @foreach ($names as $name)
        {{ $name }}  <br>
    @endforeach
</body>
</html> --}}

@extendS('app')

@section('content')
    <h1>Home Page</h1>
    @foreach ($names as $name)
        {{ $name }}  <br>
    @endforeach  
@endsection