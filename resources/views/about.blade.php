@extends('layouts.app')

@section('content')
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h1 class="fw-bold">About Our Hotel</h1>
                    <p class="text-muted mt-3">
                        Welcome to Azure Haven Hotel, a refined city retreat designed for comfort,
                        elegance, and memorable stays. From curated interiors to attentive service,
                        we focus on details that make every visit effortless and warm.
                    </p>
                    <p class="text-muted">
                        Whether you are traveling for business or leisure, our spaces are crafted to
                        help you unwind, recharge, and feel at home.
                    </p>
                </div>
                <div class="col-lg-6">
                    <img
                        src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80"
                        class="img-fluid rounded-4 shadow"
                        alt="Hotel lobby"
                    >
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-semibold">Our Services</h2>
                <p class="text-muted">Everything you need for a seamless stay.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                        <h5>Fine Dining</h5>
                        <p class="text-muted">Chef-crafted menus with seasonal ingredients and local flavors.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                        <h5>Spa and Wellness</h5>
                        <p class="text-muted">Relax with signature treatments and calming spaces.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                        <h5>24/7 Concierge</h5>
                        <p class="text-muted">Personalized assistance for tours, reservations, and requests.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <img
                        src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1200&q=80"
                        class="img-fluid rounded-4 shadow"
                        alt="Hotel room"
                    >
                </div>
                <div class="col-lg-6">
                    <h2 class="fw-semibold">A Space Designed for You</h2>
                    <p class="text-muted mt-3">
                        Our rooms combine comfort, thoughtful amenities, and modern design. Each space
                        is tailored to deliver a calm and restorative experience.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-semibold">Meet the Team</h2>
                <p class="text-muted">The people who make every stay special.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img
                            src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=800&q=80"
                            class="card-img-top"
                            alt="General Manager"
                        >
                        <div class="card-body">
                            <h5 class="card-title">Ayesha Khan</h5>
                            <p class="text-muted mb-0">General Manager</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img
                            src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=800&q=80"
                            class="card-img-top"
                            alt="Head Chef"
                        >
                        <div class="card-body">
                            <h5 class="card-title">Rohan Mehta</h5>
                            <p class="text-muted mb-0">Head Chef</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img
                            src="https://images.unsplash.com/photo-1525134479668-1bee5c7c6845?auto=format&fit=crop&w=800&q=80"
                            class="card-img-top"
                            alt="Guest Relations"
                        >
                        <div class="card-body">
                            <h5 class="card-title">Neha Kapoor</h5>
                            <p class="text-muted mb-0">Guest Relations</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
