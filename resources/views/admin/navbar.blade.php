<nav class="sidebar sidebar-offcanvas" id="sidebar">
<div id="logo" class="logo-container" style="width: 70px; height: auto; margin-bottom: 23rem; position: fixed; top: 4px; left: 3rem; z-index: 1000;">
    <a href="{{ route('redirect') }}" class="d-block">
        <img src="{{ asset('assets/images/logo_1.png') }}" class="img-fluid" alt="klassy cafe html template">
    </a>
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
                <span class="menu-title">reserved</span>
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











 <script>
        document.addEventListener('scroll', function() {
            const logo = document.getElementById('logo');
            if (window.scrollY > 0) {
                logo.style.display = 'none';
            } else {
                logo.style.display = 'block';
            }
        });
    </script>
