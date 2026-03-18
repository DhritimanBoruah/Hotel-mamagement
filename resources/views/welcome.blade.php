<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Hotel Landing') }}</title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet"
        >
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
            rel="stylesheet"
        >
        <link
            href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap"
            rel="stylesheet"
        >
        <style>
            :root {
                --brand-dark: #0f1a2b;
                --brand-gold: #c8a463;
                --brand-light: #f7f3ee;
                --brand-muted: #6b7280;
            }
            body {
                font-family: "Inter", system-ui, sans-serif;
                background: var(--brand-light);
                color: #1c1c1c;
            }
            .navbar-brand {
                font-family: "Playfair Display", "Georgia", serif;
                font-weight: 700;
                letter-spacing: 0.04em;
            }
            .hero {
                min-height: 72vh;
                background:
                    linear-gradient(180deg, rgba(15, 26, 43, 0.7), rgba(15, 26, 43, 0.7)),
                    url("https://images.unsplash.com/photo-1501117716987-c8e1ecb210e1?auto=format&fit=crop&w=2000&q=80")
                    center/cover no-repeat;
                color: #ffffff;
            }
            .hero h1 {
                font-family: "Playfair Display", "Georgia", serif;
            }
            .hero .btn-primary {
                background: var(--brand-gold);
                border-color: var(--brand-gold);
                color: #1c1c1c;
                font-weight: 600;
            }
            .search-panel {
                background: rgba(255, 255, 255, 0.96);
                border-radius: 1rem;
                box-shadow: 0 1rem 2rem rgba(15, 23, 42, 0.18);
                padding: 1.5rem;
            }
            .section-title {
                font-family: "Playfair Display", "Georgia", serif;
                font-weight: 600;
            }
            .section-pad {
                padding: 5rem 0;
            }
            .card-room img {
                height: 230px;
                object-fit: cover;
            }
            .card-hover {
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }
            .card-hover:hover {
                transform: translateY(-6px);
                box-shadow: 0 1rem 2rem rgba(15, 23, 42, 0.15);
            }
            .service-icon {
                width: 56px;
                height: 56px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 16px;
                background: #f0e8dc;
                color: #7a5b2c;
                font-size: 1.5rem;
            }
            .testimonial {
                background: #ffffff;
                border: 1px solid #ede8e2;
                border-radius: 1rem;
                padding: 1.75rem;
                height: 100%;
            }
            .text-muted-custom {
                color: var(--brand-muted);
            }
            footer {
                background: var(--brand-dark);
                color: #cfd6e2;
            }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark" style="background: var(--brand-dark);">
            <div class="container">
                <a class="navbar-brand" href="#home">Azure Haven</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="#rooms">Rooms</a></li>
                        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <section id="home" class="hero d-flex align-items-center">
            <div class="container py-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <p class="text-uppercase text-light-emphasis mb-2">Luxury city escape</p>
                        <h1 class="display-4 fw-semibold">Luxury stays curated for calm, comfort, and class.</h1>
                        <p class="lead mt-3">Experience the city from an oasis of elegance. Premium suites, world-class dining, and unforgettable hospitality.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="#rooms" class="btn btn-primary btn-lg">Book Now</a>
                            <a href="#about" class="btn btn-outline-light btn-lg">Learn More</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="search-panel">
                            <h5 class="fw-semibold mb-3">Search rooms</h5>
                            <form class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Check-in date</label>
                                    <input type="date" class="form-control" name="check_in">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Check-out date</label>
                                    <input type="date" class="form-control" name="check_out">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Guests</label>
                                    <select class="form-select" name="guests">
                                        <option value="1">1 Guest</option>
                                        <option value="2">2 Guests</option>
                                        <option value="3">3 Guests</option>
                                        <option value="4">4 Guests</option>
                                        <option value="5">5 Guests</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button type="button" class="btn btn-dark w-100">Search rooms</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="rooms" class="section-pad">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                    <div>
                        <p class="text-uppercase text-muted mb-1">Featured Rooms</p>
                        <h2 class="section-title">Stay in refined comfort</h2>
                    </div>
                    <a href="#" class="btn btn-outline-dark">View All</a>
                </div>
                @php
                    $roomImages = [
                        'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1000&q=80',
                        'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1000&q=80',
                        'https://images.unsplash.com/photo-1507089947368-19c1da9775ae?auto=format&fit=crop&w=1000&q=80',
                    ];
                @endphp
                <div class="row g-4">
                    @forelse ($featuredRooms as $room)
                        <div class="col-md-4">
                            <div class="card card-room h-100 shadow-sm card-hover">
                                <img
                                    src="{{ $room->image_url ?? $roomImages[$loop->index % count($roomImages)] }}"
                                    class="card-img-top"
                                    alt="Room"
                                >
                                <div class="card-body">
                                    <h5 class="card-title">
                                        {{ $room->roomType->name ?? ('Room ' . $room->number) }}
                                    </h5>
                                    <p class="card-text text-muted-custom">
                                        {{ $room->roomType->description ?? 'Elegant room designed for comfort.' }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">${{ number_format($room->price, 2) }}/night</span>
                                        <button class="btn btn-sm btn-dark">Reserve</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-light border">
                                No featured rooms available yet.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="about" class="section-pad" style="background: #ffffff;">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80" class="img-fluid rounded-4 shadow" alt="Hotel lobby">
                    </div>
                    <div class="col-lg-6">
                        <p class="text-uppercase text-muted mb-1">About Us</p>
                        <h2 class="section-title">A heritage of warmth and elegance</h2>
                        <p class="text-muted-custom">From curated interiors to attentive service, we focus on details that make every stay effortless. Enjoy artisan dining, serene spaces, and a team that anticipates your needs.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="section-pad">
            <div class="container">
                <div class="text-center mb-4">
                    <p class="text-uppercase text-muted mb-1">Services</p>
                    <h2 class="section-title">Everything you need, always</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-4 bg-white shadow-sm rounded-4 h-100 card-hover">
                            <div class="service-icon mb-3"><i class="bi bi-wifi"></i></div>
                            <h5>Free Wifi</h5>
                            <p class="text-muted-custom">Fast, reliable, and seamless connectivity in every room.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4 bg-white shadow-sm rounded-4 h-100 card-hover">
                            <div class="service-icon mb-3"><i class="bi bi-cup-hot"></i></div>
                            <h5>Restaurant</h5>
                            <p class="text-muted-custom">Seasonal cuisine and chef-curated tasting menus.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4 bg-white shadow-sm rounded-4 h-100 card-hover">
                            <div class="service-icon mb-3"><i class="bi bi-headset"></i></div>
                            <h5>24/7 Support</h5>
                            <p class="text-muted-custom">Friendly assistance day or night for everything you need.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="testimonials" class="section-pad" style="background: #ffffff;">
            <div class="container">
                <div class="text-center mb-4">
                    <p class="text-uppercase text-muted mb-1">Testimonials</p>
                    <h2 class="section-title">Guests love the stay</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="testimonial card-hover">
                            <p class="mb-3">"The staff remembered my preferences and made every detail feel personal."</p>
                            <div class="fw-semibold">Anika Sharma</div>
                            <div class="text-muted-custom small">Business Traveler</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="testimonial card-hover">
                            <p class="mb-3">"Calm, beautiful, and perfectly located. The spa is unforgettable."</p>
                            <div class="fw-semibold">Daniel Reed</div>
                            <div class="text-muted-custom small">Weekend Getaway</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="testimonial card-hover">
                            <p class="mb-3">"Best hotel breakfast I have had in years. We will be back soon."</p>
                            <div class="fw-semibold">Priya Kapoor</div>
                            <div class="text-muted-custom small">Family Vacation</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer id="contact" class="py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h5 class="fw-semibold">Azure Haven Hotel</h5>
                        <p class="text-muted">123 Ocean Avenue, Marina District, Kolkata</p>
                    </div>
                    <div class="col-md-3">
                        <div class="text-uppercase text-muted small">Contact</div>
                        <div>+91 98765 43210</div>
                        <div>hello@azurehaven.com</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-uppercase text-muted small">Social</div>
                        <div>Instagram</div>
                        <div>Facebook</div>
                        <div>LinkedIn</div>
                    </div>
                </div>
                <div class="border-top border-secondary mt-4 pt-3 text-muted small">
                    © 2026 Azure Haven Hotel. All rights reserved.
                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
