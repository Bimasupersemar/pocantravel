        @extends('navbar')

        @section('content')
        <div class="bg-gradient" style="background: linear-gradient(90deg, #002be9 30%, #00a6ff 100%);">
        <div class="container">
        <!-- Header -->
        <div class="text-center mb-5">
        <h1 class="display-4 text-primary fw-bold mb-3">🚌 Mau Pergi Kemana?</h1>
        <p class="lead text-primary fw-semibold">Temukan perjalanan terbaik dengan harga terjangkau</p>
        </div>

        <div class="card shadow-lg border-0 mb-5" style="border-radius: 20px;">
        <div class="card-body p-4">
        <div class="row align-items-center">
        <div class="col-lg-2 text-center mb-3 mb-lg-0">
        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
        <i class="fas fa-search text-white fs-4"></i>
        </div>
        </div>
        <div class="col-lg-10">
        <form class="row g-5" action="{{ route('search.schedules') }}" method="GET">
        <div class="col-md-3">
        <label class="form-label fw-semibold text-muted small">Dari</label>
        <input type="text" name="from" class="form-control form-control-lg border-0 bg-light"
        placeholder="Kota Asal" style="border-radius: 15px;">
        </div>
        <div class="col-md-3">
        <label class="form-label fw-semibold text-muted small">Tujuan</label>
        <input type="text" name="destination" class="form-control form-control-lg border-0 bg-light"
        placeholder="Kota Tujuan" style="border-radius: 15px;">
        </div>
        <div class="col-md-6 d-flex align-items-end">
        <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold"
        style="border-radius: 15px; background: linear-gradient(45deg, #0099ff, #00c3ff);">
        <i class="fas fa-search me-2"></i>Cari Tiket
        </button>
        </div>
        </form>
           


        </div>
        </div>
        </div>
        </div>
         <a href="{{ route('orders.index') }}" class="btn btn-primary mb-3 align-items-center">Lihat Pesanan Saya</a>

        <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-primary fw-bold mb-0">
        <i class="fas fa-clock me-2"></i>Jadwal Tersedia
        </h3>
        <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('dashboard') }}" class="btn btn-primaryx">
        <i class="fas fa-sync-alt"></i> Refresh
    </a>
</div>

        <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
        {{ count($schedules) }} Jadwal Ditemukan
        </span>
        </div>

        <div class="row g-4">
        @foreach($schedules as $schedule)
        <div class="col-lg-6 col-xl-4">
        <div class="card h-100 shadow-lg border-0 position-relative overflow-hidden" style="border-radius: 20px; transition: transform 0.3s ease;">
        <!-- Gradient Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%); z-index: 1;"></div>

        <div class="card-body p-4 position-relative" style="z-index: 2;">
        <!-- Header Bus -->
        <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h5 class="card-title fw-bold text-primary mb-1">{{ $schedule->bus->bus_name }}</h5>
            <span class="badge bg-success rounded-pill">{{ $schedule->bus->bus_type }}</span>
        </div>
        <div class="text-end">
            <div class="text-muted small">Harga mulai</div>
            <div class="h5 fw-bold text-success mb-0">
                @if($schedule->routeBus)
                    Rp{{ number_format($schedule->routeBus->price, 0, ',', '.') }}
                @else
                    <span class="text-danger">N/A</span>
                @endif
            </div>
        </div>
        </div>

        <!-- Rute -->
        <div class="mb-3">
        <div class="d-flex align-items-center justify-content-between">
            <div class="text-center">
                <div class="fw-bold">{{ $schedule->route->from }}</div>
                <small class="text-muted">Keberangkatan</small>
            </div>
            <div class="flex-grow-1 mx-3">
                <div class="border-top border-2 border-primary position-relative">
                    <i style="border-radius: 20px" class="fas fa-bus position-absolute top-50 start-50 translate-middle bg-white text-primary px-2"></i>
                </div>
            </div>
            <div class="text-center">
                <div class="fw-bold">{{ $schedule->route->destination }}</div>
                <small class="text-muted">Tujuan</small>
            </div>
        </div>
        </div>

        <div class="bg-light rounded-3 p-3 mb-3">
        <div class="row text-center">
            <div class="col-6">
                <div class="text-muted small">Berangkat</div>
                <div class="fw-bold">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}</div>
                <div class="small text-muted">{{ \Carbon\Carbon::parse($schedule->departure_time)->translatedFormat('d M Y') }}</div>
            </div>
            <div class="col-6">
                <div class="text-muted small">Tiba</div>
                <div class="fw-bold">{{ \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') }}</div>
                <div class="small text-muted">{{ \Carbon\Carbon::parse($schedule->arrival_time)->translatedFormat('d M Y') }}</div>
            </div>
        </div>
        </div>

        <a href="{{ route('orders.create', $schedule->id) }}" 
        class="btn btn-primary w-100 btn-lg fw-semibold" 
        style="border-radius: 15px; background: linear-gradient(45deg, #002fff, #0095ff);">
        <i class="fas fa-ticket-alt me-2"></i>Beli Tiket Sekarang
        </a>
        </div>

        </div>
        </div>
        @endforeach
        </div>

        @if(count($schedules) == 0)
        <div class="text-center py-5">
        <div class="card border-0 bg-transparent">
        <div class="card-body">
        <i class="fas fa-search text-white-50" style="font-size: 4rem;"></i>
        <h4 class="text-white mt-3">Tidak Ada Jadwal Ditemukan</h4>
        <p class="text-white-50">Coba ubah kriteria pencarian Anda</p>
        </div>
        </div>
        </div>
        @endif
        </div>
        </div>

        <!-- Font Awesome untuk ikon -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        <style>
        .bg-gradient {

        }

        .bg-gradient::before {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
        radial-gradient(circle at 20% 80%, rgba(4, 0, 255, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(0, 208, 255, 0.3) 0%, transparent 50%);
        }

        </style>
        @endsection
