   <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .booking-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            background: white;
            margin-bottom: 20px;
        }
        .route-display {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        .location-from, .location-to {
            text-align: center;
        }
        .location-time {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .location-name {
            font-size: 1.1rem;
            color: #6c757d;
        }
        .route-arrow {
            font-size: 2rem;
            color: #0d6efd;
        }
        .bus-info {
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        .bus-icon {
            font-size: 2rem;
            color: #6c757d;
            margin-right: 15px;
        }
        .form-section {
            padding: 20px;
        }
        .price-display {
            background: linear-gradient(135deg, #198754 0%, #0f5132 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }
        .price-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .price-amount {
            font-size: 1.8rem;
            font-weight: bold;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: bold;
        }
        .btn-secondary {
            border-radius: 10px;
            padding: 12px 20px;
        }
        .seat-input {
            max-width: 150px;
        }
    </style>
  
  @extends('navbar')

    @section('content')
    <div class="header-container">
        <div class="container">
            <h1 class="text-center"><i class="bi bi-ticket-perforated me-2"></i>Pesan Tiket</h1>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                {{-- Tampilkan error validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf

                    {{-- Hidden Field: User ID & Schedule ID --}}
                   <input type="hidden" name="user_id" disabled value="{{ auth()->id() }}">
                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                    {{-- Hidden Field untuk status dan payment_status --}}
                    <input type="hidden" name="status" id="statusInput" value="Pending">
                    <input type="hidden" name="payment_status" id="paymentStatusInput" value="Unpaid">

                    <div class="booking-card">
                        {{-- Info Rute --}}
                        <div class="route-display">
                            <div class="location-from">
                                <div class="location-time">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}</div>
                                <div class="location-name">{{ $schedule->route->from }}</div>
                            </div>
                            <div class="route-arrow">
                                <i class="bi bi-arrow-right"></i>
                            </div>
                            <div class="location-to">
                                <div class="location-time">{{ \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') }}</div>
                                <div class="location-name">{{ $schedule->route->destination }}</div>
                            </div>
                        </div>

                        {{-- Info Bus --}}
                        <div class="bus-info">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-bus-front bus-icon"></i>
                                <div>
                                    <h5 class="mb-1">{{ $schedule->bus->bus_name }}</h5>
                                    <p class="mb-0 text-muted">{{ $schedule->bus->bus_type }} - {{ $schedule->bus->seat_capacity }} Kursi</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="seat_number" class="form-label">Nomor Kursi</label>
                                    <input type="number" name="seat_number" class="form-control seat-input" id="seat_number" 
                                           min="1" max="{{ $schedule->bus->seat_capacity }}" required>
                                    <div class="form-text">Pilih nomor kursi antara 1 - {{ $schedule->bus->seat_capacity }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Berangkat</label>
                                    <input type="text" class="form-control" 
                                        value="{{ \Carbon\Carbon::parse($schedule->departure_time)->translatedFormat('d F Y') }}" disabled>
                                        
                                </div>
                              
                            </div>

                            <div class="price-display">
                                <div class="price-label">Total Harga</div>
                                <div class="price-amount">
                                    @if($schedule->routeBus)
                                        Rp{{ number_format($schedule->routeBus->price, 0, ',', '.') }}
                                    @else
                                        Harga tidak tersedia
                                    @endif
                                </div>
                                <input type="hidden" name="total_amount" 
                                       value="{{ $schedule->routeBus ? $schedule->routeBus->price : 0 }}">
                            </div>

                            <div class="row">
                                
                                <div class="col-md-6 mb-6">
                                    <label for="payment_status" class="form-label fw-semibold">Nama Penumpang :</label>
                                    <label for="user" class="user fw-bold">{{ auth()->user()->name }}</label>
                                     <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                                     
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('schedules.index') }}" class="btn btn-secondary me-md-2">Batal</a>
                                <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endsection