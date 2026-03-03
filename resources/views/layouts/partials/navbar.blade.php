<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
        </li>
        @role('editor')
            <li class="nav-item"><a class="nav-link" href="{{ route('settings.users.index') }}">User</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('settings.roles.index') }}">Roles</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('settings.permissions.index') }}">Permissions</a></li>
        @endrole
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="dropdown-item" href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                {{ __('Logout') }}
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#"><i class="fas fa-expand-arrows-alt"></i></a>
        </li>
    </ul>
</nav>
