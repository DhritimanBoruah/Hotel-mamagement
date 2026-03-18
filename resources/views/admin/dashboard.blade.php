@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-lg-4">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="bg-primary-subtle text-primary rounded-3 p-3">
                            <i class="bi bi-building fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted">Total Rooms</div>
                            <div class="h4 mb-0">{{ $totalRooms ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="bg-success-subtle text-success rounded-3 p-3">
                            <i class="bi bi-door-open fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted">Available Rooms</div>
                            <div class="h4 mb-0">{{ $availableRooms ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="bg-warning-subtle text-warning rounded-3 p-3">
                            <i class="bi bi-door-closed fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted">Booked Rooms</div>
                            <div class="h4 mb-0">{{ $bookedRooms ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="bg-info-subtle text-info rounded-3 p-3">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted">Total Customers</div>
                            <div class="h4 mb-0">{{ $totalCustomers ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="bg-secondary-subtle text-secondary rounded-3 p-3">
                            <i class="bi bi-calendar-check fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted">Total Bookings</div>
                            <div class="h4 mb-0">{{ $totalBookings ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="bg-success-subtle text-success rounded-3 p-3">
                            <i class="bi bi-currency-dollar fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted">Total Revenue</div>
                            <div class="h4 mb-0">${{ number_format($totalRevenue ?? 0, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Monthly Bookings</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="monthlyBookingsChart" height="120"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Room Occupancy Rate</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="occupancyChart" height="220"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card shadow-sm h-100 card-hover">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Revenue Overview</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="110"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const bookingsData = @json($monthlyBookings ?? []);
            const revenueData = @json($monthlyRevenue ?? []);
            const occupiedRooms = @json($occupiedRooms ?? 0);
            const availableRooms = @json($availableRooms ?? 0);

            new Chart(document.getElementById('monthlyBookingsChart'), {
                type: 'line',
                data: {
                    labels: bookingsData.labels || [],
                    datasets: [
                        {
                            label: 'Bookings',
                            data: bookingsData.counts || [],
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79,70,229,0.15)',
                            tension: 0.3,
                            fill: true,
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

            new Chart(document.getElementById('revenueChart'), {
                type: 'bar',
                data: {
                    labels: revenueData.labels || [],
                    datasets: [
                        {
                            label: 'Revenue',
                            data: revenueData.totals || [],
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

            new Chart(document.getElementById('occupancyChart'), {
                type: 'pie',
                data: {
                    labels: ['Occupied', 'Available'],
                    datasets: [
                        {
                            data: [occupiedRooms, availableRooms],
                            backgroundColor: ['#f59e0b', '#e5e7eb'],
                            borderWidth: 0,
                        },
                    ],
                },
                options: {
                    plugins: {
                        legend: { position: 'bottom' },
                    },
                },
            });
        });
    </script>
@endsection
