@extends('navbar')

@section('content')
<div class="container">
    <h1>Tambah Rute</h1>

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

    <form action="{{ route('routes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="from" class="form-label">Dari</label>
            <input type="text" name="from" id="from" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="destination" class="form-label">Tujuan</label>
            <input type="text" name="destination" id="destination" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('routes.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection