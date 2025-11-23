@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🧾 Rendelés #{{ $order->order_id }} Részletei</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Vissza a listához</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="row">
        
        {{-- Állapot Frissítés --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Állapot Frissítése</div>
                <div class="card-body">
                    <form action="{{ route('orders.updateStatus', $order->order_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status" class="form-label">Állapot:</label>
                            <select class="form-select" id="status" name="status" required>
                                @foreach (['Új', 'Feldolgozás alatt', 'Elküldve', 'Teljesítve', 'Törölve'] as $status)
                                    <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Mentés</button>
                    </form>
                    <h4 class="mt-4 text-center">Végösszeg: <span class="badge bg-dark">{{ number_format($order->total_price, 0, ',', '.') }} Ft</span></h4>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            </div>

        <div class="col-12 mt-3">
            </div>
    </div>
</div>
@endsection