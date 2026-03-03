<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a  class="brand-link text-center">
      {{-- <img src="{{ asset('dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
      <span class="brand-text font-weight-bold">{{env("APP_NAME")}}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a class="d-block">{{ Auth::user()->name }}</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <!-- <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div> -->

      <!-- Sidebar Menu -->
    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
              @can('dashboard')
               <li class="nav-item">
                    <a href="{{url('/home')}}" class="nav-link {{ Request::is('home') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-tachometer"></i>
                      <p>
                        Dashboard
                      </p>
                    </a>
                </li>
              @endcan
              @can('tasks')
                <li class="nav-item {{ Request::is('tasks*') ? 'menu-is-opening menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="fas fa-exchange-alt nav-icon"></i>
                        <p>
                            Tasks
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('create')
                        <li class="nav-item">
                            <a href="{{route('tasks.create')}}" class="nav-link {{ Request::is('tasks/create') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                        @endcan
                        @can('view')
                        <li class="nav-item">
                            <a href="{{route('tasks.index')}}" class="nav-link {{ Request::is('tasks') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>View</p>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
              @endcan
              @can('activity_logs')
                <li class="nav-item">
                    <a href="{{route('activity-logs.index')}}" class="nav-link {{ Request::is('activity-logs') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-list nav-icon"></i>
                        <p>
                            Activity Logs
                        </p>
                    </a>
                </li>
              @endcan
            </ul>
        </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
