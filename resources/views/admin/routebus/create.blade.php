@extends('navbar')

@section('content')
<div class="container">
    <h1>Tambah Harga Bus per Rute</h1>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mb-3">Kembali</a>
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('routebus.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="route_id" class="form-label">Pilih Rute</label>
            <select name="route_id" id="route_id" class="form-control" required>
                <option value="" disabled selected>-- Pilih Rute --</option>
                @foreach($routes as $route)
                    <option value="{{ $route->id }}">{{ $route->from }} → {{ $route->destination }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="bus_id" class="form-label">Pilih Bus</label>
            <select name="bus_id" id="bus_id" class="form-control" required>
                <option value="" disabled selected>-- Pilih Bus --</option>
                @foreach($buses as $bus)
                    <option value="{{ $bus->id }}">{{ $bus->bus_name }} ({{ $bus->bus_type }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Harga</label>
            <input type="number" name="price" id="price" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
