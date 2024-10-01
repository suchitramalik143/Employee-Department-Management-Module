<aside class="navbar navbar-vertical navbar-expand navbar-light" data-bs-theme="light" id="adminSideMenu">
    <div class="container-fluid">
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="/home">
                <img src="{{asset('images/logo_full.png')}}" alt="{{config('app.name')}}"
                     class="navbar-brand-image full-logo">
                <img src="{{asset('images/logo.png')}}" alt="{{config('app.name')}}"
                     class="navbar-brand-image small-logo">
            </a>
        </h1>
        <div class="collapse navbar-collapse" id="navbar-menu-vertical">
            <ul class="navbar-nav pt-lg-3">
                <li class="nav-item ">
                    <a class="nav-link" href="{{ route('admin.list') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-home i19 nav-link-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Home
                        </span>
                    </a>
                </li>


                <li class="nav-item dropdown ">
                    <a class="nav-link dropdown-toggle "
                       href="#navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-user i19 nav-link-icon"></i>
                        </span>
                        <span class="nav-link-title">
                           Admin
                        </span>
                    </a>
                    <div class="dropdown-menu ">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item " href="{{ route('admin.list') }}">
                                Listing
                            </a>
                            <a class="dropdown-item " href="{{ route('admin.support.request') }}">
                                Support request
                            </a>
                            <a class="dropdown-item  href="{{ route('admin.node.location') }}">
                                Node location
                            </a>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown {{ isActiveRoute(['support.faq','support.about.us','support.contact.us'], true) }}">
                    <a class="nav-link dropdown-toggle {{ isActiveRoute(['support.faq','support.about.us','support.contact.us'], true, [], 'show open-active') }}"
                       href="#navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-diamond i19 nav-link-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Terriano
                        </span>
                    </a>
                    <div class="dropdown-menu {{ isActiveRoute(['support.faq','support.about.us','support.contact.us'], true, [], 'show open-active') }}">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item " href="{{ route('support.faq') }}">
                                Faq
                            </a>
                            <a class="dropdown-item " href="{{ route('support.about.us') }}">
                                About us
                            </a>
                            <a class="dropdown-item " href="{{ route('support.contact.us') }}">
                                Contact us
                            </a>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown ">
                    <a class="nav-link dropdown-toggle "
                       href="#navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-chart-pie i19 nav-link-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Size Charts
                        </span>
                    </a>
                    <div class="dropdown-menu ">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item " href="{{ route('size.chart') }}">
                                Lists
                            </a>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown ">
                    <a class="nav-link dropdown-toggle "
                       href="#navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-coins i19 nav-link-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Currency
                        </span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item " href="{{ route('currency') }}">
                                Lists
                            </a>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown {">
                    <a class="nav-link dropdown-toggle "
                       href="#navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-sitemap i19 nav-link-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Materials
                        </span>
                    </a>
                    <div class="dropdown-menu ">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item " href="{{ route('materials') }}">
                                Lists
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>


</aside>
