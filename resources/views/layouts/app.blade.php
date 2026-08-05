<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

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

    /*
        Brand palette — pulled directly from the logo:
        the bolt runs from violet to electric cyan, so
        those are the only two accent colors used site-wide.
    */
    :root {
        --erebus-violet: #a020f0;
        --erebus-cyan: #06c7e8;

        --erebus-violet-rgb: 160, 32, 240;
        --erebus-cyan-rgb: 6, 199, 232;

        --erebus-bg: #05060d;
        --erebus-bg-light: #0b0e1c;
        --erebus-border: #1c2036;
    }

.erebus-bg {
    background-color: var(--erebus-bg);

    background-image:
        radial-gradient(circle at 15% 20%, rgba(160, 32, 240, .35), transparent 20%),
        radial-gradient(circle at 85% 75%, rgba(6, 199, 232, .30), transparent 25%),
        radial-gradient(circle at 50% 100%, rgba(160, 32, 240, .15), transparent 30%);

    background-attachment: fixed;
}
    body {

         /* background: linear-gradient(
            8deg,
            var(--erebus-violet),
            var(--erebus-bg),
            var(--erebus-cyan) */
        );
        /* background-color: rgba(var(--erebus-bg)); */
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }


    /* Logo mark */

    .erebus-logo-img {
        height: 44px;
        width: auto;
        filter: drop-shadow(0 0 10px rgba(var(--erebus-cyan-rgb), .25));
    }


    /* Gradient text (violet -> cyan) */

    .erebus-gradient-text {
        background: linear-gradient(
            90deg,
            var(--erebus-violet),
            var(--erebus-cyan)
        );

        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;

        background-clip: text;
    }


    /* Solid gradient surface */

    .erebus-gradient {
        background: linear-gradient(
            90deg,
            var(--erebus-violet) 0%,
            var(--erebus-cyan) 100%
        );
    }


    /* Primary button */

    .btn-erebus {
        border: none;

        color: #fff;

        background: linear-gradient(
            90deg,
            var(--erebus-violet),
            var(--erebus-cyan)
        );

        transition: .2s ease;
    }


    .btn-erebus:hover {
        color: #fff;

        transform: translateY(-2px);

        box-shadow:
            0 8px 25px rgba(var(--erebus-cyan-rgb), .3);
    }


    /* Outline button */

    .btn-erebus-outline {
        border: 1px solid var(--erebus-cyan);

        color: var(--erebus-cyan);

        background: transparent;

        transition: .2s ease;
    }


    .btn-erebus-outline:hover {
        color: var(--erebus-bg);

        background: var(--erebus-cyan);

        box-shadow: 0 8px 25px rgba(var(--erebus-cyan-rgb), .25);
    }


    /* Gradient border */

    .erebus-border {
        border: 1px solid transparent;

        background:
            linear-gradient(var(--erebus-bg-light), var(--erebus-bg-light)) padding-box,
            linear-gradient(
                90deg,
                var(--erebus-violet),
                var(--erebus-cyan)
            ) border-box;
    }


    /* Navbar */

    .erebus-navbar {
        background-color: rgba(5, 6, 13, .95);
        border-bottom: 1px solid var(--erebus-border) !important;
        backdrop-filter: blur(6px);
    }


    /* Nav links */

    .erebus-navbar .nav-link {
        color: #aeb4c7;
        transition: .2s ease;
    }


    .erebus-navbar .nav-link:hover,
    .erebus-navbar .nav-link.active {
        color: var(--erebus-cyan);
    }


    /* General links */

    .erebus-link {
        color: #aeb4c7;
        transition: .2s ease;
    }


    .erebus-link:hover {
        color: var(--erebus-cyan);
    }


    /* Footer */

    .erebus-footer {
        background-color: #000 !important;
        border-top: 1px solid var(--erebus-border) !important;
    }


    .erebus-footer a {
        text-decoration: none;
    }


    .erebus-footer a:hover {
        color: var(--erebus-cyan) !important;
    }

</style>
</head>


<body class="bg-dark text-light erebus-bg">


    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-dark erebus-navbar">

        <div class="container">

            <a
                class="navbar-brand d-flex align-items-center gap-2"
                href="/"
            >


                <span class="fw-bold erebus-gradient-text">
                    EREBUSGEAR
                </span>
            </a>


            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Ouvrir le menu"
            >

                <span class="navbar-toggler-icon"></span>

            </button>


            <div
                class="collapse navbar-collapse"
                id="mainNavbar"
            >

                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/"
                        >
                            Accueil
                        </a>

                    </li>


                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/products"
                        >
                            Produits
                        </a>

                    </li>


                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/#about"
                        >
                            À propos
                        </a>

                    </li>



                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/#engagments"
                        >
                            Nos Engagments
                        </a>

                    </li>

                </ul>


                <a
                    href="/panier"
                    class="btn btn-erebus-outline"
                >

                    <i class="bi bi-cart3"></i>

                    Panier

                </a>

            </div>

        </div>

    </nav>


    <!-- CONTENT -->

    <main>

        @yield('content')

    </main>


    <!-- FOOTER -->

    <footer class="erebus-footer mt-5">

        <div class="container py-5">

            <div class="row g-4">


                <div class="col-md-6">

                    <h5 class="fw-bold d-flex align-items-center gap-2">



                        <span class="erebus-gradient-text">
                            EREBUSGEAR
                        </span>

                    </h5>


                    <p class="text-secondary mb-0">

                        Des accessoires intelligents et modernes
                        pour votre quotidien.

                    </p>

                </div>


                <div class="col-md-3">

                    <h6 class="erebus-gradient-text">
                        Navigation
                    </h6>


                    <ul class="list-unstyled">

                        <li class="mb-2">

                            <a
                                href="/"
                                class="erebus-link"
                            >
                                Accueil
                            </a>

                        </li>


                        <li class="mb-2">

                            <a
                                href="/products"
                                class="erebus-link"
                            >
                                Produits
                            </a>

                        </li>


                        <li class="mb-2">

                            <a
                                href="/#about"
                                class="erebus-link"
                            >
                                À propos
                            </a>

                        </li>

                        <li>

                            <a
                                href="/#engagments"
                                class="erebus-link"
                            >
                                Nos Engagments
                            </a>

                        </li>

                    </ul>

                </div>


                <div class="col-md-3">

                    <h6 class="erebus-gradient-text">
                        Suivez-nous
                    </h6>


                    <div class="d-flex gap-3 fs-5">

                        <a href="https://www.instagram.com/erebusgear/" class="erebus-link">
                            <i class="bi bi-instagram"></i>
                        </a>

                        <a href="#" class="erebus-link">
                            <i class="bi bi-facebook"></i>
                        </a>

                        <a href="#" class="erebus-link">
                            <i class="bi bi-tiktok"></i>
                        </a>

                    </div>

                </div>

            </div>


            <hr style="border-color: var(--erebus-border);" class="my-4">


            <p class="text-center text-secondary mb-0">

                <small>

                    © {{ date('Y') }} ErebusGear —
                    Tous droits réservés.

                </small>

            </p>

        </div>

    </footer>


    <!-- Bootstrap JS -->

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    ></script>

</body>

</html>
