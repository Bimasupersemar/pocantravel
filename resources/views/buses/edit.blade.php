@extends('navbar')

@section('content')
<div class="container">
    <h1>Edit Bus</h1>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buses.update', $bus->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="bus_name" class="form-label">Nama Bus</label>
            <input type="text" name="bus_name" id="bus_name" class="form-control" 
                value="{{ old('bus_name', $bus->bus_name) }}" required>
        </div>

        <div class="mb-3">
            <label for="bus_type" class="form-label">Tipe</label>
            <select name="bus_type" id="bus_type" class="form-control" required>
                <option value="Ekonomi" {{ old('bus_type', $bus->bus_type) == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                <option value="Executive" {{ old('bus_type', $bus->bus_type) == 'Executive' ? 'selected' : '' }}>Executive</option>
                <option value="VIP" {{ old('bus_type', $bus->bus_type) == 'VIP' ? 'selected' : '' }}>VIP</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="seat_capacity" class="form-label">Kapasitas Kursi</label>
            <input type="number" name="seat_capacity" id="seat_capacity" class="form-control" 
                value="{{ old('seat_capacity', $bus->seat_capacity) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('buses.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
