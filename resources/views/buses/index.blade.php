  <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header-container {
            background: linear-gradient(135deg, #1660a1 0%, #0c65ff 100%);
            color: white;
            border-radius: 20px 20px 20px 20px;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .bus-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
            overflow: hidden;
            background: white;
        }
        .bus-card:hover {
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
        .bus-icon {
            font-size: 2.5rem;
            color: #0088ff;
            margin-bottom: 15px;
        }
        .capacity-display {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #e9ecef;
            border-radius: 10px;
            padding: 8px 15px;
            margin: 10px 0;
        }
        .action-buttons .btn {
            margin-left: 5px;
            margin-bottom: 5px;
            border-radius: 8px;
        }
        .empty-state {
            text-align: center;
            padding: 40px 0;
            color: #0088ff;
        }
        .empty-state i {
            font-size: 5rem;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            text-align: center;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #0088ff;
        }
        .stat-label {
            color: #0069d1;
            font-size: 0.9rem;
        }
    </style>
 
 @extends('navbar')

    @section('content')
    <div class="header-container">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0"><i class="bi bi-bus-front me-2"></i>Manajemen Bus</h1>
                <div>
                    <a href="{{ route('buses.create') }}" class="btn btn-light me-2"><i class="bi bi-plus-circle me-1"></i>Tambah Bus</a>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        @if(count($buses) > 0)
            <!-- Statistik -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-number">{{ count($buses) }}</div>
                        <div class="stat-label">Total Bus</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-number">
                            {{ $buses->where('bus_type', 'Eksekutif')->count() }}
                        </div>
                        <div class="stat-label">Bus Eksekutif</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-number">
                            {{ $buses->sum('seat_capacity') }}
                        </div>
                        <div class="stat-label">Total Kapasitas Kursi</div>
                    </div>
                </div>
            </div>
            
            <!-- Daftar Bus -->
            <div class="row">
                @foreach($buses as $bus)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card bus-card h-100">
                        <div class="card-body position-relative">
                            <span class="badge bus-type-badge 
                                @if($bus->bus_type == 'Executive') bg-success 
                                @elseif($bus->bus_type == 'VIP') bg-primary 
                                @else bg-danger 
                                @endif">
                                {{ $bus->bus_type }}
                            </span>
                            
                            <div class="text-center">
                                <i class="bi bi-bus-front bus-icon"></i>
                                <h5 class="card-title">{{ $bus->bus_name }}</h5>
                            </div>
                            
                            <div class="capacity-display">
                                <i class="bi bi-people-fill me-2"></i>
                                <span>{{ $bus->seat_capacity }} Kursi</span>
                            </div>
                            
                            <div class="d-flex justify-content-center action-buttons mt-4">
                                <a href="{{ route('buses.edit', $bus->id) }}" class="btn btn-warning btn-md">
                                    <i class=""></i> Edit
                                </a>
                                <form action="{{ route('buses.destroy', $bus->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-md" onclick="return confirm('Hapus bus ini?')">
                                        <i class=""></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-bus-front"></i>
                <h3>Belum Ada Bus Terdaftar</h3>
                <p>Tambahkan bus baru untuk mengelola armada Anda</p>
                <a href="{{ route('buses.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Bus Pertama
                </a>
            </div>
        @endif
    </div>
    @endsection