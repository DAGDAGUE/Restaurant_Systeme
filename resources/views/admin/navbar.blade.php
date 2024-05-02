<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-start fixed-top">
        <h1 style="width: 10px ; color:azure; margin-left: 2rem;" >ADMIIIIN</h1>
    </div>
    <ul class="nav" style="margin-right: 5rem;">
        <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ route('users') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-account-multiple"></i> </span>
                <span class="menu-title">Users</span>
            </a>
        </li>

        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ route('foodmenu') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-silverware-variant"></i>
                </span>
                <span class="menu-title">FoodMenu</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ route('viewchef') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-chef-hat"></i>
                </span>
                <span class="menu-title">Chefs</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ route('viewreservation') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-calendar-check"></i>
                </span>
                <span class="menu-title">Reservations</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ route('orders') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-cart"></i>

                </span>
                <span class="menu-title">Orders</span>
            </a>
        </li>

    </ul>
</nav>
