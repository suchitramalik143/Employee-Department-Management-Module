<aside class="navbar navbar-vertical navbar-expand navbar-light" data-bs-theme="light" id="adminSideMenu">
    <div class="container-fluid">
       
        <div class="collapse navbar-collapse" id="navbar-menu-vertical">
            <ul class="navbar-nav pt-lg-3">
                <li class="nav-item ">
                    <a class="nav-link" href="{{ route('admin.task.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-home i19 nav-link-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Home
                        </span>
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link" href="{{ route('employees.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-clipboard-text i19 nav-link-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Employees
                        </span>
                    </a>
                    <a class="nav-link" href="{{ route('department.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-clipboard-text i19 nav-link-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Departments
                        </span>
                    </a>
                   
                </li>
            </ul>
        </div>
</aside>
