<!DOCTYPE html>
<html lang="en">

<head>

    <base href="/public">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <title>Klassy Cafe - Restaurant HTML Template</title>
    <!--

TemplateMo 558 Klassy Cafe

https://templatemo.com/tm-558-klassy-cafe

-->
    <!-- Additional CSS Files -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">

    <link rel="stylesheet" href="assets/css/templatemo-klassy-cafe.css">

    <link rel="stylesheet" href="assets/css/owl-carousel.css">

    <link rel="stylesheet" href="assets/css/lightbox.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

</head>

<body>

    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- ***** Preloader End ***** -->


    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <div>
                            <!-- ***** Logo Start ***** -->
                            <div class="logoDiv">
                                <a href="index.html" class="logo">
                                    <img src="assets/images/logo_1.png" align="klassy cafe html template">
                                </a>
                            </div>
                        </div>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <div>
                            <ul class="nav">
                                <li class="scroll-to-section"><a href="{{ route('redirect') }}" class="active">Home</a>
                                </li>
                                <li class="scroll-to-section"><a href="{{ route('redirect') }}#about">About</a></li>
                                <li class="scroll-to-section"><a href="{{ route('redirect') }}#menu">Menu</a></li>
                                <li class="scroll-to-section"><a href="{{ route('redirect') }}#chefs">Chefs</a></li>
                                <li class="scroll-to-section">
                                    @auth
                                        <a href="{{ route('showcart', Auth::user()->id) }}">
                                            <!-- get the id of the login user (user) -->
                                            Cart[{{ $count ?? 0 }}]
                                        </a>
                                    @endauth

                                    @guest
                                        Cart[0]
                                    @endguest

                                </li>
                                <li class="scroll-to-section"><a href="{{ route('redirect') }}#reservation">Contact
                                        Us</a></li>


                                <li>
                                    @if (Route::has('login'))
                                        <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                                            @auth
                                    <li>
                                        <x-app-layout>

                                        </x-app-layout>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a>
                                    </li>
                                    @if (Route::has('register'))
                                        <li>
                                            <a href="{{ route('register') }}"
                                                class="text-sm text-gray-700 underline">Register</a>
                                        </li>
                                    @endif
                                @endauth
                        </div>
                        @endif
                        </li>

                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                </div>
                </nav>
            </div>
        </div>
        </div>
    </header>


    <div id="top">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <table class="table table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>Food Name</th>
                                <th>Food Price</th>
                                <th>Quantity</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <form action="{{ route('orderconfirm') }}" method="post">
                                @csrf
                                @foreach ($data as $item)
                                    <tr>
                                        <td>
                                            <input type="text" name="foodname[]" value="{{ $item->title }}" hidden>
                                            {{ $item->title }}
                                        </td>
                                        <td>
                                            <input type="text" name="price[]" value="{{ $item->price }}" hidden>
                                            {{ $item->price }}
                                        </td>
                                        <td>
                                            <input type="text" name="quantity[]" value="{{ $item->quantity }}"
                                                hidden>
                                            {{ $item->quantity }}
                                        </td>
                                        <td>
                                            <a href="{{ route('remove', $item->id) }}"
                                                class="btn btn-danger">Remove</a>
                                        </td>
                                    </tr>
                                @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>



        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="text-center">
                        <button class="btn btn-primary" type="button" id="order">Order Now</button>
                    </div>
                    <div id="appear" style="display: none;">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input style="width: 40rem" type="text" class="form-control" id="name"
                                name="name" placeholder="Name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input style="width: 40rem" type="number" class="form-control" id="phone"
                                name="phone" placeholder="Phone" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input style="width: 40rem" type="text" class="form-control" id="address"
                                name="address" placeholder="Your Address" required>
                        </div>
                        <div class="text-center mb-6">
                            <button type="submit" class="btn btn-success">Order Confirm</button>
                            <button id="close" type="button" class="btn btn-danger">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </form>
    </div>














    <!-- if you click order now he wille show you the input to confirme your order -->
    <script>
        $(document).ready(function() {
            $("#order").click(function() {
                $("#appear").slideDown();
            });

            $("#close").click(function() {
                $("#appear").slideUp();
            });
        });
    </script>







    <!-- jQuery -->
    <script src="assets/js/jquery-2.1.0.min.js"></script>

    <!-- Bootstrap -->
    <script src="assets/js/popper.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Plugins -->
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/accordions.js"></script>
    <script src="assets/js/datepicker.js"></script>
    <script src="assets/js/scrollreveal.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/imgfix.min.js"></script>
    <script src="assets/js/slick.js"></script>
    <script src="assets/js/lightbox.js"></script>
    <script src="assets/js/isotope.js"></script>

    <!-- Global Init -->
    <script src="assets/js/custom.js"></script>
    <script>
        $(function() {
            var selectedClass = "";
            $("p").click(function() {
                selectedClass = $(this).attr("data-rel");
                $("#portfolio").fadeTo(50, 0.1);
                $("#portfolio div").not("." + selectedClass).fadeOut();
                setTimeout(function() {
                    $("." + selectedClass).fadeIn();
                    $("#portfolio").fadeTo(50, 1);
                }, 500);

            });
        });
    </script>
</body>

</html>
