  <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header-container {
            background: linear-gradient(135deg, #0062cc 0%, #0095ff 100%);
            color: white;
            border-radius: 20px 20px 20px 20px;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .schedule-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
            overflow: hidden;
        }
        .schedule-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }
        .bus-type-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .route-line {
            display: flex;
            align-items: center;
            margin: 15px 0;
        }
        .route-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #0d6efd;
            margin-right: 10px;
        }
        .route-dot-end {
            background-color: #198754;
        }
        .route-line-connector {
            width: 2px;
            height: 30px;
            background-color: #dee2e6;
            margin-left: 5px;
            margin-right: 15px;
        }
        .price-tag {
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
        }
        .action-buttons .btn {
            margin-left: 5px;
            margin-bottom: 5px;
            border-radius: 8px;
        }
        .time-display {
            font-size: 1.1rem;
            font-weight: 500;
        }
        .location-display {
            font-size: 0.9rem;
            color: #6c757d;
        }
        .empty-state {
            text-align: center;
            padding: 40px 0;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 5rem;
            margin-bottom: 20px;
            color: #dee2e6;
        }
    </style>
 
 @extends('navbar')

    @section('content')
    <div class="header-container">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Jadwal Tersedia</h1>
                <div>
                    <a href="{{ route('schedules.create') }}" class="btn btn-light me-2"><i class="bi bi-plus-circle me-1"></i>Tambah Jadwal</a>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        @if(count($schedules) > 0)
            <div class="row">
                @foreach($schedules as $schedule)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card schedule-card h-100">
                        <div class="card-body position-relative">
                            <span class="badge bus-type-badge 
                                @if($schedule->bus->bus_type == 'Eksekutif') bg-success 
                                @elseif($schedule->bus->bus_type == 'Bisnis') bg-primary 
                                @else bg-secondary 
                                @endif">
                                {{ $schedule->bus->bus_type }}
                            </span>
                            
                            <h5 class="card-title">{{ $schedule->bus->bus_name }}</h5>
                            
                            <div class="route-line">
                                <div class="route-dot"></div>
                                <div>
                                    <div class="time-display">{{ \Carbon\Carbon::parse($schedule->departure_time)->translatedFormat('H.i') }}</div>
                                    <div class="location-display">{{ $schedule->route->from }}</div>
                                </div>
                            </div>
                            
                            <div class="route-line-connector"></div>
                            
                            <div class="route-line">
                                <div class="route-dot route-dot-end"></div>
                                <div>
                                    <div class="time-display">{{ \Carbon\Carbon::parse($schedule->arrival_time)->translatedFormat('H.i') }}</div>
                                    <div class="location-display">{{ $schedule->route->destination }}</div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <div class="text-muted small">{{ \Carbon\Carbon::parse($schedule->departure_time)->translatedFormat('d F Y') }}</div>
                                    <div class="price-tag mt-1">
                                        @if($schedule->routeBus)
                                            Rp{{ number_format($schedule->routeBus->price, 0, ',', '.') }}
                                        @else
                                            Tidak tersedia
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="action-buttons d-flex flex-column">
                                    <a href="{{ route('schedules.edit', $schedule->id) }}" class="btn btn-success btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" 
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm mt-1">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                <h3>Belum Ada Jadwal Tersedia</h3>
                <p>Tambahkan jadwal baru untuk menampilkannya di sini</p>
                <a href="{{ route('schedules.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Jadwal Pertama
                </a>
            </div>
        @endif
    </div>
    @endsection
