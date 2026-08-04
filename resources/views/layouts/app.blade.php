<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'ErebusGear')
    </title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>

        :root {
            --bg-dark: #080b1a;
            --bg-secondary: #0d1126;
            --bg-card: #111630;

            --violet: #7c3aed;
            --violet-light: #a78bfa;

            --text-main: #f5f3ff;
            --text-muted: #a5a7bd;

            --border: rgba(167, 139, 250, 0.15);
        }


        * {
            box-sizing: border-box;
        }


        body {

            background: var(--bg-dark);

            color: var(--text-main);

            font-family: Arial, sans-serif;

        }


        /* =========================
           NAVBAR
        ========================= */

        .store-navbar {

            background: rgba(8, 11, 26, 0.85);

            backdrop-filter: blur(12px);

            border-bottom: 1px solid var(--border);

        }


        .navbar-brand {

            color: white !important;

            font-weight: 700;

            letter-spacing: 1px;

        }


        .navbar-brand span {

            color: var(--violet-light);

        }


        .nav-link {

            color: var(--text-muted) !important;

            transition: .2s;

        }


        .nav-link:hover {

            color: white !important;

        }


        .cart-button {

            position: relative;

            color: white;

            font-size: 1.2rem;

        }


        .cart-count {

            position: absolute;

            top: -7px;

            right: -9px;

            background: var(--violet);

            color: white;

            font-size: .65rem;

            width: 18px;

            height: 18px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

        }


        /* =========================
           HERO
        ========================= */

        .hero {

            min-height: 80vh;

            display: flex;

            align-items: center;

            position: relative;

            overflow: hidden;

            background:

                radial-gradient(
                    circle at 75% 40%,
                    rgba(124, 58, 237, .22),
                    transparent 35%
                );

        }


        .hero::before {

            content: "";

            position: absolute;

            width: 500px;

            height: 500px;

            background: rgba(79, 70, 229, .12);

            filter: blur(120px);

            border-radius: 50%;

            right: -100px;

            top: 100px;

        }


        .hero-badge {

            display: inline-block;

            padding: 7px 14px;

            border: 1px solid rgba(167, 139, 250, .3);

            border-radius: 50px;

            color: var(--violet-light);

            background: rgba(124, 58, 237, .08);

            font-size: .8rem;

            text-transform: uppercase;

            letter-spacing: 1px;

        }


        .hero h1 {

            font-size: clamp(3rem, 6vw, 5.5rem);

            font-weight: 800;

            line-height: 1;

            letter-spacing: -3px;

        }


        .hero h1 span {

            background: linear-gradient(
                90deg,
                #8b5cf6,
                #c4b5fd
            );

            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;

        }


        .hero p {

            color: var(--text-muted);

            max-width: 550px;

            font-size: 1.1rem;

            line-height: 1.8;

        }


        /* =========================
           BUTTONS
        ========================= */

        .btn-violet {

            background: var(--violet);

            color: white;

            border: none;

            padding: 12px 25px;

            border-radius: 8px;

            transition: .2s;

        }


        .btn-violet:hover {

            background: #6d28d9;

            color: white;

            transform: translateY(-2px);

        }


        .btn-outline-violet {

            border: 1px solid var(--violet);

            color: var(--violet-light);

            padding: 12px 25px;

            border-radius: 8px;

        }


        .btn-outline-violet:hover {

            background: var(--violet);

            color: white;

        }


        /* =========================
           SECTIONS
        ========================= */

        .section {

            padding: 100px 0;

        }


        .section-dark {

            background: var(--bg-secondary);

        }


        .section-title {

            font-weight: 700;

            font-size: 2.3rem;

        }


        .section-subtitle {

            color: var(--text-muted);

        }


        /* =========================
           PRODUCT CARDS
        ========================= */

        .product-card {

            background: var(--bg-card);

            border: 1px solid var(--border);

            border-radius: 14px;

            overflow: hidden;

            height: 100%;

            transition: .25s;

        }


        .product-card:hover {

            transform: translateY(-5px);

            border-color: rgba(167, 139, 250, .4);

            box-shadow:
                0 15px 40px rgba(0, 0, 0, .3);

        }


        .product-image {

            height: 240px;

            width: 100%;

            object-fit: cover;

            background: #0b0e20;

        }


        .product-card-body {

            padding: 20px;

        }


        .product-name {

            color: white;

            font-weight: 600;

        }


        .product-price {

            color: var(--violet-light);

            font-size: 1.1rem;

            font-weight: 700;

        }


        /* =========================
           ABOUT
        ========================= */

        .about-box {

            background: linear-gradient(
                135deg,
                rgba(124, 58, 237, .12),
                rgba(30, 41, 100, .15)
            );

            border: 1px solid var(--border);

            border-radius: 20px;

            padding: 60px;

        }


        /* =========================
           WHY US
        ========================= */

        .feature-box {

            padding: 30px;

            border: 1px solid var(--border);

            background: var(--bg-card);

            border-radius: 14px;

        }


        .feature-icon {

            width: 50px;

            height: 50px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: rgba(124, 58, 237, .15);

            color: var(--violet-light);

            border-radius: 10px;

            font-size: 1.3rem;

        }


        .feature-box p {

            color: var(--text-muted);

        }


        /* =========================
           FOOTER
        ========================= */

        footer {

            background: #060816;

            border-top: 1px solid var(--border);

            padding: 60px 0 30px;

        }


        footer p {

            color: var(--text-muted);

        }


        .footer-link {

            color: var(--text-muted);

            text-decoration: none;

            transition: .2s;

        }


        .footer-link:hover {

            color: var(--violet-light);

        }


        .social-link {

            color: var(--text-muted);

            font-size: 1.2rem;

            margin-right: 15px;

            transition: .2s;

        }


        .social-link:hover {

            color: var(--violet-light);

        }


    </style>

</head>


<body>


<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar navbar-expand-lg store-navbar sticky-top">

    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">

            EREBUS<span>GEAR</span>

        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#storeNavbar"
        >

            <i class="bi bi-list text-white fs-3"></i>

        </button>


        <div
            class="collapse navbar-collapse"
            id="storeNavbar"
        >

            <ul class="navbar-nav mx-auto gap-lg-3">

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('home') }}"
                    >
                        Home
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('products.index') }}"
                    >
                        Products
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="#about"
                    >
                        About
                    </a>

                </li>

            </ul>


            <div class="d-flex align-items-center">

                <a
                    href="#"
                    class="cart-button text-decoration-none"
                >

                    <i class="bi bi-bag"></i>

                    <span class="cart-count">
                        0
                    </span>

                </a>

            </div>

        </div>

    </div>

</nav>


<!-- =========================
     CONTENT
========================= -->

<main>

    @yield('content')

</main>


<!-- =========================
     FOOTER
========================= -->

<footer>

    <div class="container">

        <div class="row g-5">

            <div class="col-lg-5">

                <h4 class="fw-bold">

                    EREBUS<span style="color:#a78bfa">
                        GEAR
                    </span>

                </h4>

                <p class="mt-3">

                    Smart accessories and modern technology
                    for everyday life.

                </p>

                <div class="mt-4">

                    <a href="#" class="social-link">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="#" class="social-link">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="#" class="social-link">
                        <i class="bi bi-tiktok"></i>
                    </a>

                </div>

            </div>


            <div class="col-6 col-lg-2">

                <h6 class="text-white fw-bold">
                    Store
                </h6>

                <div class="d-flex flex-column gap-2 mt-3">

                    <a
                        href="{{ route('home') }}"
                        class="footer-link"
                    >
                        Home
                    </a>

                    <a
                        href="{{ route('products.index') }}"
                        class="footer-link"
                    >
                        Products
                    </a>

                    <a
                        href="#"
                        class="footer-link"
                    >
                        Cart
                    </a>

                </div>

            </div>


            <div class="col-6 col-lg-2">

                <h6 class="text-white fw-bold">
                    Information
                </h6>

                <div class="d-flex flex-column gap-2 mt-3">

                    <a href="#about" class="footer-link">
                        About Us
                    </a>

                    <a href="#" class="footer-link">
                        Contact
                    </a>

                </div>

            </div>

        </div>


        <hr class="my-5 border-secondary">


        <div class="d-flex justify-content-between flex-wrap gap-2">

            <p class="mb-0">

                © {{ date('Y') }} ErebusGear.
                All rights reserved.

            </p>

            <p class="mb-0">

                Built with Laravel.

            </p>

        </div>

    </div>

</footer>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>
