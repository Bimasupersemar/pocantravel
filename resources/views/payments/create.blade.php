@extends('navbar')

@section('content')
<div class="container">
    <h2>Konfirmasi Pembayaran</h2>

    {{-- Error Message --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Create Payment --}}
    <form action="{{ route('payments.store', $order->id) }}" method="POST">
        @csrf

        {{-- Order Info --}}
        <div class="mb-3">
            <label class="form-label">Order ID</label>
            <input type="text" class="form-control" value="{{ $order->id }}" readonly>
            <input type="hidden" name="order_id" value="{{ $order->id }}">
        </div>

        {{-- Amount --}}
        <div class="mb-3">
            <label class="form-label">Jumlah Pembayaran</label>
            <input type="text" class="form-control" 
                   value="Rp{{ number_format($order->total_amount, 0, ',', '.') }}" readonly>
            <input type="hidden" name="amount" value="{{ $order->total_amount }}">
        </div>

        {{-- Payment Method --}}
        <div class="mb-3">
            <label for="payment_method" class="form-label">Metode Pembayaran</label>
            <select name="payment_method" id="payment_method" class="form-select" required>
                <option value="">-- Pilih Metode --</option>
                <option value="transfer">Transfer Bank</option>
                <option value="ewallet">E-Wallet</option>
            </select>
        </div>

        {{-- Hidden Fields --}}
        <input type="hidden" name="payment_status" value="success"> 
        <input type="hidden" name="transaction_id" value="{{ Str::uuid() }}">

        {{-- Submit Button --}}
        <button type="submit" class="btn btn-success">Bayar Sekarang</button>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
