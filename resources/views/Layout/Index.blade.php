<!DOCTYPE html>
<html lang="id">
@include('Components.Head')
<body class="bg-slate-50 antialiased">

    @include('Components.Sidebar')
    @include('Components.Header')

    <main id="main-wrapper">
        <div class="content-body">
            @yield('content')
        </div>

        @include('Components.Footer')
    </main>

    @include('Components.Scripts')
</body>
</html> 