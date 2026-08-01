{{-- contoh isi layout --}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- @include('Components.Head') --}}
</head>
<body>

    {{-- LOADER --}}
    {{-- @include('Components.Preloader') --}}

    <div id="main-wrapper">

        {{-- HEADER --}}
        @include('Components.Header')

        {{-- SIDEBAR --}}
        @include('Components.Sidebar')

        {{-- MAIN CONTENT --}}
        <main class="content-body">
            @yield('content')
        </main>
        
        @include('Components.Footer')

    </div>
     @include('Components.Scripts')

</body>
</html>
