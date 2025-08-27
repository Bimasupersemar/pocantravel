@extends('navbar')

@section('content')
<div class="container-fluid bg-light min-vh-100 py-4">
    <div class="container">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold text-dark mb-1">📋 Daftar Semua Pesanan</h2>
                        <p class="text-muted mb-0">Kelola dan lihat detail semua pesanan tiket</p>
                    </div>
                    <a class="btn btn-outline-primary btn-lg" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Filter & Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body text-center">
                        <h3 class="fw-bold">{{ $orders->count() }}</h3>
                        <p class="mb-0">Total Pesanan</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-success text-white">
                    <div class="card-body text-center">
                        <h3 class="fw-bold">{{ $orders->where('payment', '!=', null)->count() }}</h3>
                        <p class="mb-0">Sudah Bayar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-warning text-white">
                    <div class="card-body text-center">
                        <h3 class="fw-bold">{{ $orders->where('payment', null)->count() }}</h3>
                        <p class="mb-0">Belum Bayar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body text-center">
                        <h3 class="fw-bold">{{ $orders->groupBy('user_id')->count() }}</h3>
                        <p class="mb-0">Pengguna</p>
                    </div>
                </div>
            </div>
        </div>
        
    <a href="{{ route('buses.index') }}" class="btn btn-primary mb-3">Tambah Armada Bus</a>
    <a href="{{ route('routes.index') }}" class="btn btn-primary mb-3">Tambah Rute</a>
    <a href="{{ route('routebus.create') }}" class="btn btn-primary mb-3">Tambah Rute Bus</a>
    <a href="{{ route('schedules.index') }}" class="btn btn-primary mb-3">Tambah Jadwal</a>

        <div class="row g-4">
            @foreach($orders as $order)
            <div class="col-lg-6 col-xl-4">
                <!-- Ticket Card -->
                <div class="card border-0 shadow-lg position-relative overflow-hidden" style="border-radius: 20px;">
                    <!-- Header dengan status -->
                    <div class="card-header border-0 {{ $order->payment ? 'bg-success' : 'bg-warning' }} text-white position-relative">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold">TIKET BUS</h6>
                                <small class="opacity-75">Order #{{ $order->id }}</small>
                            </div>
                            <div class="text-end">
                                <span class="badge {{ $order->payment ? 'bg-light text-success' : 'bg-light text-warning' }} px-3 py-2">
                                    {{ $order->payment ? '✓ LUNAS' : '⏳ PENDING' }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Decorative circles -->
                        <div class="position-absolute" style="right: -20px; top: -20px; width: 60px; height: 60px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                        <div class="position-absolute" style="left: -30px; bottom: -30px; width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                    </div>

                    <div class="card-body p-4">
                        <!-- Passenger Info -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-primary rounded-circle p-2 me-3">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $order->user->name }}</h6>
                                    <small class="text-muted">Penumpang</small>
                                </div>
                            </div>
                        </div>

                        <!-- Route Info -->
                        <div class="mb-3">
                            <div class="row align-items-center">
                                <div class="col-4 text-center">
                                    <div class="fw-bold text-primary">{{ $order->schedule->route->from }}</div>
                                    <small class="text-muted">Dari</small>
                                </div>
                                <div class="col-4 text-center">
                                    <i class="fas fa-bus text-primary fs-4"></i>
                                    <div class="border-top border-2 border-primary mt-1"></div>
                                </div>
                                <div class="col-4 text-center">
                                    <div class="fw-bold text-primary">{{ $order->schedule->route->destination }}</div>
                                    <small class="text-muted">Ke</small>
                                </div>
                            </div>
                        </div>

                        <!-- Bus & Seat Info -->
                        <div class="bg-light rounded-3 p-3 mb-3">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="text-muted small">Bus</div>
                                    <div class="fw-bold">{{ $order->schedule->bus->bus_name }}</div>
                                    <div class="small text-primary">{{ $order->schedule->bus->bus_type }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small">Kursi</div>
                                    <div class="fw-bold fs-4 text-success">{{ $order->seat_number }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule Info -->
                        <div class="mb-3">
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-muted small">Berangkat</div>
                                    <div class="fw-bold">{{ \Carbon\Carbon::parse($order->schedule->departure_time)->format('H:i') }}</div>
                                    <div class="small">{{ \Carbon\Carbon::parse($order->schedule->departure_time)->translatedFormat('d M Y') }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small">Tiba</div>
                                    <div class="fw-bold">{{ \Carbon\Carbon::parse($order->schedule->arrival_time)->format('H:i') }}</div>
                                    <div class="small">{{ \Carbon\Carbon::parse($order->schedule->arrival_time)->translatedFormat('d M Y') }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Price & Status -->
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Total Harga:</span>
                                <span class="fw-bold fs-5 text-success">
                                    @if($order->schedule->routeBus)
                                        Rp{{ number_format($order->schedule->routeBus->price, 0, ',', '.') }}
                                    @else
                                        N/A
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Status:</span>
                                <span class="badge {{ $order->status == 'confirmed' ? 'bg-success' : ($order->status == 'pending' ? 'bg-warning' : 'bg-danger') }} px-3 py-2">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                

                    <!-- Ticket perforation effect -->
                    <div class="position-absolute start-0 top-50 translate-middle-y">
                        <div class="bg-light rounded-circle" style="width: 20px; height: 20px; margin-left: -10px;"></div>
                    </div>
                    <div class="position-absolute end-0 top-50 translate-middle-y">
                        <div class="bg-light rounded-circle" style="width: 20px; height: 20px; margin-right: -10px;"></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($orders->isEmpty())
        <div class="text-center py-5">
            <div class="card border-0 bg-light">
                <div class="card-body py-5">
                    <i class="fas fa-ticket-alt text-muted" style="font-size: 4rem;"></i>
                    <h4 class="text-muted mt-3">Belum Ada Pesanan</h4>
                    <p class="text-muted">Pesanan akan muncul di sini setelah ada yang memesan tiket</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal untuk detail -->


<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
function printTicket(orderId) {
    // Implementasi print tiket
    window.print();
}

function viewDetails(orderId) {
    // Implementasi view detail
    $('#detailModal').modal('show');
    // Load detail content via AJAX if needed
}

// Print styles
window.addEventListener('beforeprint', function() {
    document.body.classList.add('printing');
});

window.addEventListener('afterprint', function() {
    document.body.classList.remove('printing');
});
</script>

<style>
@media print {
    .printing .container-fluid {
        background: white !important;
    }
    
    .printing .card {
        break-inside: avoid;
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    
    .printing .btn, .printing .card-footer {
        display: none !important;
    }
}

.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
}

/* Ticket perforation animation */
@keyframes perforate {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.card:hover .position-absolute .bg-light {
    animation: perforate 0.5s ease-in-out;
}
</style>
@endsection
