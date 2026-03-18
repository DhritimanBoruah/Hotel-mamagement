@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h4 mb-0">Reports</h1>
                <p class="text-muted">Booking activity and revenue summary</p>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-body">
                        <div class="text-muted">Total Revenue</div>
                        <div class="h3 mb-0">${{ number_format($totalRevenue ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Monthly Revenue</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="monthlyRevenueChart" height="110"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Bookings</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Room</th>
                                <th>Customer</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $booking)
                                <tr>
                                    <td>{{ $booking->room->number ?? 'N/A' }}</td>
                                    <td>{{ $booking->customer->name ?? 'N/A' }}</td>
                                    <td>{{ optional($booking->check_in)->format('Y-m-d') }}</td>
                                    <td>{{ optional($booking->check_out)->format('Y-m-d') }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No bookings found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            {{ $bookings->links() }}
        </div>
    </div>

    <script>
        const revenueLabels = @json($monthlyRevenueLabels ?? []);
        const revenueAmounts = @json($monthlyRevenueAmounts ?? []);

        new Chart(document.getElementById('monthlyRevenueChart'), {
            type: 'bar',
            data: {
                labels: revenueLabels,
                datasets: [
                    {
                        label: 'Revenue',
                        data: revenueAmounts,
                        backgroundColor: '#10b981',
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                },
            },
        });
    </script>
@endsection
