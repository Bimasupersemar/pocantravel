@extends('navbar')

@section('content')
<div class="container">
    <h1>Tambah Bus</h1>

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

    <form action="{{ route('buses.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="bus_name" class="form-label">Nama Bus</label>
            <input type="text" name="bus_name" id="bus_name" class="form-control" placeholder="Masukkan nama bus" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Tipe</label>
            <select name="bus_type" id="bus_type" class="form-control" required>
                <option value="" disabled selected>Pilih tipe bus</option>
                <option value="Ekonomi">Ekonomi</option>
                <option value="Executive">Executive</option>
                <option value="VIP">VIP</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="capacity" class="form-label">Kapasitas Kursi</label>
            <input type="number" name="seat_capacity" id="seat_capacity" class="form-control" placeholder="Jumlah kursi" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('buses.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
