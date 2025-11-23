@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🧾 Rendelés #{{ $order->order_id }} Részletei</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Vissza a rendelésekhez</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        
        {{-- Állapot Frissítés és Összeg --}}
        <div class="col-lg-4 col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-gear-fill me-2"></i> Rendeléskezelés
                </div>
                <div class="card-body">
                    <h5 class="card-title text-center text-primary mb-3">Állapot frissítése</h5>
                    <form action="{{ route('orders.updateStatus', $order->order_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">Jelenlegi állapot:</label>
                            <select class="form-select" id="status" name="status" required>
                                @foreach (['Új', 'Feldolgozás alatt', 'Elküldve', 'Teljesítve', 'Törölve'] as $status)
                                    <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100 mt-2">Állapot Mentése</button>
                    </form>
                    <hr>
                    <div class="alert alert-light text-center mt-3">
                        <p class="mb-0 fs-5">Végösszeg:</p>
                        <h4 class="fw-bold text-dark">{{ number_format($order->total_price, 0, ',', '.') }} Ft</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Felhasználó és Szállítási adatok --}}
        <div class="col-lg-8 col-md-7">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <i class="bi bi-person-fill me-2"></i> Felhasználó és Szállítási adatok
                </div>
                <div class="card-body">
                    <p><strong>Rendelés dátuma:</strong> {{ \Carbon\Carbon::parse($order->order_date)->format('Y. m. d. H:i') }}</p>
                    <hr>
                    <p class="mb-1"><strong>Név:</strong> {{ $order->user->username ?? 'N/A' }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}</p>
                    @if ($order->user->address)
                        <h6 class="mt-3">Szállítási cím:</h6>
                        <address class="ms-3">
                            {{ $order->user->address->zipcode }}, {{ $order->user->address->city }}<br>
                            {{ $order->user->address->street }}, {{ $order->user->address->country }}
                        </address>
                    @else
                        <p class="text-danger mt-3">Nincs rögzített szállítási cím a felhasználóhoz.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Rendelési Tételek --}}
        <div class="col-12 mt-4">
            <h3>Rendelt Termékek</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle bg-white shadow-sm">
                    <thead class="table-secondary">
                        <tr>
                            <th>Termék (Cím)</th>
                            <th class="text-center">Kategória</th>
                            <th class="text-center">Egységár</th>
                            <th class="text-center">Mennyiség</th>
                            <th class="text-end">Részösszeg</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product->title ?? 'Törölt Termék' }}</td>
                            <td class="text-center">{{ $item->product->category ?? 'N/A' }}</td>
                            <td class="text-center">{{ number_format($item->product->price ?? 0, 0, ',', '.') }} Ft</td>
                            <td class="text-center">{{ $item->quantity }} db</td>
                            <td class="text-end fw-bold">{{ number_format($item->subtotal_price, 0, ',', '.') }} Ft</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection