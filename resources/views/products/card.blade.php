<div class="col-md-6 col-lg-4 col-xl-3">

                    <div class="card h-100 bg-black border-secondary rounded-4 overflow-hidden">


                        <!-- Image -->

                        @if($product->images->isNotEmpty())

                            <img
                                src="{{ asset('storage/products/' . $product->images->first()->image) }}"
                                class="card-img-top"
                                alt="{{ $product->name }}"
                                style="
                                    height: 250px;
                                    object-fit: cover;
                                "
                            >

                        @else

                            <div
                                class="d-flex align-items-center justify-content-center bg-dark"
                                style="height: 250px;"
                            >

                                <i class="bi bi-image fs-1 text-secondary"></i>

                            </div>

                        @endif


                        <!-- Content -->

                        <div class="card-body d-flex flex-column p-4">

                            <h5 class="card-title fw-bold">
                                {{ $product->name }}
                            </h5>


                            <p class="card-text text-secondary small">

                                {{ Str::limit($product->description, 80) }}

                            </p>


                            <!-- Price -->

                            @if($product->variants->count() > 1)

                                @php
                                    $minPrice = $product->variants->min('sell_price');
                                    $maxPrice = $product->variants->max('sell_price');
                                @endphp

                                <p class="fw-bold text-primary mb-3">

                                    {{ number_format($minPrice, 0, ',', ' ') }}
                                    DA

                                    -

                                    {{ number_format($maxPrice, 0, ',', ' ') }}
                                    DA

                                </p>

                            @else

                                <p class="fw-bold text-primary mb-3">

                                    {{ number_format($product->variants->first()->sell_price ?? 0, 0, ',', ' ') }}
                                    DA

                                </p>

                            @endif


                            <!-- Button -->

                            <a
                                href="{{ route('products.store.show', $product->slug) }}"
                                class="btn btn-outline-primary mt-auto"
                            >

                                Voir le produit

                                <i class="bi bi-arrow-right ms-1"></i>

                            </a>

                        </div>

                    </div>

                </div>
