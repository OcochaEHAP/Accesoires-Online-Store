@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

<style>
    .hero {
        background-size: cover;
            background-position: center;
        height: 100vh;
        background-image: url({{ asset('images/banner.png') }});

    }
</style>

<div class="py-5 d-flex justify-center  hero"  >
        <div class="col-lg-6 align-content-center p-4">

    <p class="text-uppercase fw-semibold text-info mb-3">
        Technologie • Performance • Style
    </p>

    <h1 class="display-2 fw-bold mb-4">
        Passez au niveau supérieur.
    </h1>

    <p class="lead text-light opacity-75 mb-4">
        Découvrez des accessoires modernes conçus pour améliorer
        votre quotidien, votre setup et votre expérience.
    </p>

    <a href="/products" class="btn btn-primary btn-lg px-4">
        Découvrir nos produits
        <i class="bi bi-arrow-right ms-2"></i>
    </a>

</div>

</div>
<div class="container">
{{-- <section class="py-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-5">

            <div>

                <h2 class="fw-bold">
                    Nouveautés
                </h2>

                <p class="text-muted mb-0">
                    Découvrez les derniers produits ajoutés à notre boutique.
                </p>

            </div>

            <a
                href="{{ route('products.index') }}"
                class="btn btn-outline-primary"
            >
                Voir tout
            </a>

        </div>

        <div class="row g-4">

            @foreach($latestProducts as $product)

                @include('products.card', [
                    'product' => $product
                ])


            @endforeach

        </div>

    </div>

</section> --}}



    <section class="py-5">

    <div class="container py-5">

        <!-- Titre -->

        <div class="text-center mb-5">

            <p class="text-uppercase fw-semibold text-info mb-2">
                Pourquoi nous choisir ?
            </p>

            <h2 class="display-5 fw-bold">
                Pourquoi <span class="text-primary">ErebusGear</span> ?
            </h2>

            <p class="text-secondary mx-auto" style="max-width: 650px;">
                Plus que de simples accessoires, nous sélectionnons
                des produits pensés pour améliorer votre quotidien.
            </p>

        </div>


        <!-- Features -->

        <div class="row g-4">


            <!-- Technologie -->

            <div class="col-md-6 col-lg-3">

                <div class="h-100 p-4 text-center border border-secondary rounded-4">

                    <div class="fs-1 text-primary mb-3">
                        <i class="bi bi-cpu"></i>
                    </div>

                    <h4 class="fw-bold">
                        Technologie
                    </h4>

                    <p class="text-secondary mb-0">
                        Des accessoires modernes intégrant les
                        dernières technologies pour vous accompagner
                        au quotidien.
                    </p>

                </div>

            </div>


            <!-- Performance -->

            <div class="col-md-6 col-lg-3">

                <div class="h-100 p-4 text-center border border-secondary rounded-4">

                    <div class="fs-1 text-info mb-3">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                    <h4 class="fw-bold">
                        Performance
                    </h4>

                    <p class="text-secondary mb-0">
                        Des produits sélectionnés pour offrir
                        une expérience pratique, efficace et fiable.
                    </p>

                </div>

            </div>


            <!-- Style -->

            <div class="col-md-6 col-lg-3">

                <div class="h-100 p-4 text-center border border-secondary rounded-4">

                    <div class="fs-1 text-primary mb-3">
                        <i class="bi bi-stars"></i>
                    </div>

                    <h4 class="fw-bold">
                        Style
                    </h4>

                    <p class="text-secondary mb-0">
                        Des accessoires qui combinent fonctionnalité
                        et design pour s'intégrer à votre univers.
                    </p>

                </div>

            </div>


            <!-- Qualité -->

            <div class="col-md-6 col-lg-3">

                <div class="h-100 p-4 text-center border border-secondary rounded-4">

                    <div class="fs-1 text-info mb-3">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h4 class="fw-bold">
                        Qualité
                    </h4>

                    <p class="text-secondary mb-0">
                        Nous privilégions des produits que nous
                        pouvons proposer avec confiance.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<section id="about" class="py-5">

    <div class="container py-5">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <p class="text-uppercase fw-semibold mb-2"
                   style="color: #a855f7; text-shadow: 0 0 15px #a855f7;">
                    À propos de nous
                </p>

                <h2 class="display-5 fw-bold mb-4">
                    Bienvenue dans
                    <span class="text-primary">ErebusGear.</span>
                </h2>

            </div>


            <div class="col-lg-6">

                <p class="lead text-light">
                    ErebusGear est une marque dédiée aux accessoires
                    technologiques qui rendent le quotidien plus simple,
                    pratique et connecté.
                </p>

                <p class="text-secondary">
                    Nous sélectionnons des produits modernes en mettant
                    l'accent sur leur utilité, leur design et leur
                    capacité à répondre aux besoins réels de nos clients.
                    De la technologie du quotidien aux solutions
                    intelligentes pour la maison et les espaces de travail,
                    notre objectif est de proposer des produits qui ont
                    réellement leur place dans votre environnement.
                </p>

                <p class="text-secondary mb-0">
                    ErebusGear évolue avec sa communauté et notre sélection
                    s'enrichira progressivement avec de nouvelles
                    technologies et de nouveaux accessoires.
                </p>

            </div>

        </div>

    </div>

</section>


<section class="py-5" id="engagments">

    <div class="container py-5">

        <div class="text-center mb-5">

            <p class="text-uppercase fw-semibold mb-2"
               style="color: #a855f7; text-shadow: 0 0 15px #a855f7;">
                Nos engagements
            </p>

            <h2 class="display-5 fw-bold">
                Achetez en toute
                <span class="text-primary">confiance.</span>
            </h2>

            <p class="text-secondary mx-auto" style="max-width: 650px;">
                Nous faisons de votre satisfaction et de votre confiance
                notre priorité.
            </p>

        </div>


        <div class="row g-4">


            <!-- Livraison -->

            <div class="col-md-6 col-lg-4">

                <div class="h-100 p-4 border border-secondary rounded-4">

                    <div class="fs-1 text-info mb-3">
                        <i class="bi bi-truck"></i>
                    </div>

                    <h5 class="fw-bold">
                        Livraison partout en Algérie
                    </h5>

                    <p class="text-secondary mb-0">
                        Nous livrons nos produits dans toutes les
                        wilayas d'Algérie.
                    </p>

                </div>

            </div>


            <!-- Packaging -->

            <div class="col-md-6 col-lg-4">

                <div class="h-100 p-4 border border-secondary rounded-4">

                    <div class="fs-1 mb-3"
                         style="color: #a855f7;">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <h5 class="fw-bold">
                        Emballage soigné
                    </h5>

                    <p class="text-secondary mb-0">
                        Chaque commande est préparée avec soin afin
                        que votre produit arrive dans les meilleures
                        conditions.
                    </p>

                </div>

            </div>


            <!-- Garantie -->

            <div class="col-md-6 col-lg-4">

                <div class="h-100 p-4 border border-secondary rounded-4">

                    <div class="fs-1 text-info mb-3">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h5 class="fw-bold">
                        Garantie
                    </h5>

                    <p class="text-secondary mb-0">
                        Nos produits bénéficient d'une garantie selon
                        les conditions indiquées sur chaque produit.
                    </p>

                </div>

            </div>


            <!-- Service client -->

            <div class="col-md-6 col-lg-4">

                <div class="h-100 p-4 border border-secondary rounded-4">

                    <div class="fs-1 mb-3"
                         style="color: #a855f7;">
                        <i class="bi bi-headset"></i>
                    </div>

                    <h5 class="fw-bold">
                        Service client
                    </h5>

                    <p class="text-secondary mb-0">
                        Notre équipe reste à votre écoute pour répondre
                        à vos questions et vous accompagner.
                    </p>

                </div>

            </div>


            <!-- Confiance -->

            <div class="col-md-6 col-lg-4">

                <div class="h-100 p-4 border border-secondary rounded-4">

                    <div class="fs-1 text-info mb-3">
                        <i class="bi bi-heart"></i>
                    </div>

                    <h5 class="fw-bold">
                        Votre confiance avant tout
                    </h5>

                    <p class="text-secondary mb-0">
                        Nous voulons construire une relation durable
                        avec nos clients, basée sur la confiance
                        et la transparence.
                    </p>

                </div>

            </div>


            <!-- Paiement -->

            <div class="col-md-6 col-lg-4">

                <div class="h-100 p-4 border border-secondary rounded-4">

                    <div class="fs-1 mb-3"
                         style="color: #a855f7;">
                        <i class="bi bi-cash-coin"></i>
                    </div>

                    <h5 class="fw-bold">
                        Paiement à la livraison
                    </h5>

                    <p class="text-secondary mb-0">
                        Commandez simplement et payez votre commande
                        à sa réception.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="py-5">

    <div class="container py-5">

        <div
            class="rounded-4 p-5 text-center"
            style="
                background: linear-gradient(
                    135deg,
                    rgba(160, 32, 240, 0.15),
                    rgba(37, 99, 235, 0.15),
                    rgba(6, 199, 232, 0.10)
                );
                border: 1px solid rgba(139, 92, 246, 0.35);
            "
        >

            <p
                class="text-uppercase fw-semibold mb-3"
                style="
                    color: #a855f7;
                    text-shadow: 0 0 15px #a855f7;
                "
            >
                Votre prochain accessoire vous attend
            </p>


            <h2 class="display-5 fw-bold mb-3">
                Prêt à passer au
                <span class="text-primary">
                    niveau supérieur ?
                </span>
            </h2>


            <p
                class="text-secondary mx-auto mb-4"
                style="max-width: 600px;"
            >
                Découvrez notre sélection d'accessoires modernes
                et trouvez le produit qui correspond à vos besoins.
            </p>


            <a
                href="/products"
                class="btn btn-primary btn-lg px-5"
            >
                Découvrir nos produits

                <i class="bi bi-arrow-right ms-2"></i>

            </a>

        </div>

    </div>

</section>
</div>
@endsection
