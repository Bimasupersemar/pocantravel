@extends('navbar')

@section('content')
<div class="container">
    <h1>Edit Jadwal</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="route_id" class="form-label">Rute</label>
            <select name="route_id" id="route_id" class="form-control" required>
                <option value="" disabled>-- Pilih Rute --</option>
                @foreach($routes as $route)
                    <option value="{{ $route->id }}" 
                        {{ $schedule->route_id == $route->id ? 'selected' : '' }}>
                        {{ $route->from }} → {{ $route->destination }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="bus_id" class="form-label">Bus</label>
            <select name="bus_id" id="bus_id" class="form-control" required>
                <option value="" disabled>-- Pilih Bus --</option>
                @foreach($buses as $bus)
                    <option value="{{ $bus->id }}" 
                        {{ $schedule->bus_id == $bus->id ? 'selected' : '' }}>
                        {{ $bus->bus_name }} ({{ $bus->bus_type }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Harga Otomatis --}}
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="text" id="price" class="form-control" 
                value="Rp {{ number_format($schedule->price, 0, ',', '.') }}" readonly>
        </div>

        {{-- Waktu Berangkat --}}
        <div class="mb-3">
            <label for="departure_time" class="form-label">Waktu Berangkat</label>
           <input type="datetime-local" name="departure_time" id="depparture_time" 
                   class="form-control" min="{{ now()->format('Y-m-d\TH:i') }}" required>
        </div>

        {{-- Waktu Tiba --}}
        <div class="mb-3">
            <label for="arrival_time" class="form-label">Waktu Tiba</label>
           <input type="datetime-local" name="arrival_time" id="arrival_time" 
                   class="form-control" min="{{ now()->format('Y-m-d\TH:i') }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
    function updatePrice() {
        let route_id = document.getElementById('route_id').value;
        let bus_id = document.getElementById('bus_id').value;

        if(route_id && bus_id) {
            fetch(`/get-price/${route_id}/${bus_id}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('price').value = data.price
                        ? 'Rp ' + new Intl.NumberFormat('id-ID').format(data.price)
                        : 'Tidak tersedia';
                });
        }
    }

    document.getElementById('route_id').addEventListener('change', updatePrice);
    document.getElementById('bus_id').addEventListener('change', updatePrice);
</script>
@endsection
