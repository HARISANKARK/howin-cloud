<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.partials.head')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <input type="hidden" name="BASE_URL" id="BASE_URL" value="{{ URL::to('/') }}">

    <div class="wrapper">

        {{-- Navbar --}}
        @include('layouts.partials.navbar')

        {{-- Sidebar --}}
        @include('layouts.partials.sidebar')

        {{-- Main Content --}}
        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <section class="content pt-3">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>
        </div>

        {{-- Footer --}}
        @include('layouts.partials.footer')

        {{-- Control Sidebar (optional) --}}
        <aside class="control-sidebar control-sidebar-dark"></aside>
    </div>

    {{-- Scripts --}}
    @include('layouts.partials.scripts')
</body>
</html>
