@extends('navbar')

@section('content')
<div class="container">
    <h3 class="mb-3">Manajemen Rute</h3>
    <a href="{{ route('routes.create') }}" class="btn btn-primary mb-3">+ Tambah Rute</a>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mb-3">Kembali</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Rute Awal</th>
                <th>Tujuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($routes as $i => $r)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $r->from }}</td>
                <td>{{ $r->destination }}</td>
                {{-- <td>Rp {{ number_format($r->price, 0, ',', '.') }}</td> --}}
                <td>
                    <a href="{{ route('routes.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('routes.destroy', $r->id) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus Rute ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">Belum ada Rute</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
