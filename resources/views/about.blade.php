@extendS('app')

@section('content')
    <h1>About Page</h1>
    @foreach ($about as $about)
        {{ $about }}  <br>
    @endforeach  
@endsection