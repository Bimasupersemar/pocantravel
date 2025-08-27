@extends('navbar')

@section('content')
<div class="container">
    <h2 class="mb-4">Jadwal Tersedia</h2>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Bus</th>
                <th>Tipe</th>
                <th>Berangkat</th>
                <th>Tiba</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $schedule)
            <tr>
                <td>{{ $schedule->bus->bus_name }}</td>
                <td>{{ $schedule->bus->bus_type }}</td>
                <td>{{ $schedule->departure_time }}</td>
                <td>{{ $schedule->arrival_time }}</td>
                <td>Rp{{ number_format($schedule->route->price, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('user.booking', $schedule->id) }}" class="btn btn-success btn-sm">Pesan</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
