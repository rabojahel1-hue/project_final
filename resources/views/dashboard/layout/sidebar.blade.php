<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
        <i class="fas fa-hospital-user brand-image img-circle elevation-3 mt-1 ml-3"></i>
        <span class="brand-text font-weight-light">Family Doctor</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex border-bottom border-secondary align-items-center">
            <div class="image">
                @php
                    $malePath = asset('dashboard_assets/dist/img/male-snap.png');
                    $femalePath = asset('dashboard_assets/dist/img/female-snap.png');

                    if (auth()->check() && auth()->user()->image) {
                        $userImage = asset('storage/' . auth()->user()->image);
                    } else {
                        $userImage = (auth()->check() && auth()->user()->gender == 'female') ? $femalePath : $malePath;
                    }
                @endphp

                <img src="{{ $userImage }}"
                    class="img-circle elevation-2"
                    style="width: 40px; height: 40px; object-fit: cover; border: 1.5px solid #4f5962;"
                    alt="User"
                    onerror="this.src='{{ asset('dashboard_assets/dist/img/avatar5.png') }}'">
            </div>
            <div class="info">
                <a href="#" class="d-block ml-2 font-weight-600" style="color: #c2c7d0;">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-flat nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Request::is('admin') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard Home</p>
                    </a>
                </li>

                <li class="nav-header text-muted font-weight-bold mt-2">ADMINISTRATION</li>
                <li class="nav-item {{ Request::is('*users*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Request::is('*users*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>User Management <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.users.index') }}" class="nav-link {{ Request::is('*/users') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Users</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.create') }}" class="nav-link {{ Request::is('*/users/create') ? 'active' : '' }}">
                                <i class="far fa-plus-square nav-icon text-warning"></i>
                                <p>Add New User</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.trash') }}" class="nav-link {{ Request::is('*/users/trash') ? 'active' : '' }}">
                                <i class="fas fa-trash-alt nav-icon text-danger"></i>
                                <p>Users Trash</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header text-muted font-weight-bold mt-2">MEDICAL MANAGEMENT</li>

                <li class="nav-item {{ Request::is('*doctors*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Request::is('*doctors*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-md"></i>
                        <p>Doctors <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.doctors.index') }}" class="nav-link {{ Request::is('*/doctors') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Doctors List</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.doctors.create') }}" class="nav-link {{ Request::is('*/doctors/create') ? 'active' : '' }}">
                                <i class="far fa-plus-square nav-icon text-success"></i>
                                <p>Add New Doctor</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.doctors.trash') }}" class="nav-link {{ Request::is('*/doctors/trash') ? 'active' : '' }}">
                                <i class="fas fa-trash-alt nav-icon text-danger"></i>
                                <p>Doctors Trash</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item {{ Request::is('*services*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Request::is('*services*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-briefcase-medical"></i>
                        <p>Medical Services <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.services.index') }}" class="nav-link {{ Request::is('*/services') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Services</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.services.create') }}" class="nav-link {{ Request::is('*/services/create') ? 'active' : '' }}">
                                <i class="far fa-plus-square nav-icon text-info"></i>
                                <p>Add New Service</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.services.trash') }}" class="nav-link {{ Request::is('*/services/trash') ? 'active' : '' }}">
                                <i class="fas fa-trash-alt nav-icon text-danger"></i>
                                <p>Services Trash</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>Appointments</p>
                    </a>
                </li>

                <li class="nav-header text-muted font-weight-bold mt-2">ACCOUNT</li>
                <li class="nav-item">
                    <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</aside>
