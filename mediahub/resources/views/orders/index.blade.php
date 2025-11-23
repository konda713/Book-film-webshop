@extends('layouts.app') // Feltételezve, hogy ez tartalmazza a Bootstrap CSS-t

@section('content')
<div class="container my-5">
    <h1 class="mb-4">📦 Rendelések Áttekintése</h1>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#ID</th>
                            <th>Felhasználó</th>
                            <th>Dátum</th>
                            <th>Állapot</th>
                            <th class="text-end">Összeg</th>
                            <th class="text-center">Műveletek</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                        <tr>
                            <td class="fw-bold">{{ $order->order_id }}</td>
                            <td>
                                {{ $order->user->username ?? 'Törölt Felhasználó' }}
                                <br>
                                <small class="text-muted">{{ $order->user->email ?? '' }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($order->order_date)->format('Y. m. d. H:i') }}</td>
                            <td>
                                {{-- Állapot jelölése dinamikus badge-el --}}
                                <span class="badge 
                                    @if($order->status == 'Teljesítve') bg-success
                                    @elseif($order->status == 'Törölve') bg-danger
                                    @elseif($order->status == 'Elküldve') bg-primary
                                    @else bg-warning text-dark
                                    @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="text-end fw-bold">{{ number_format($order->total_price, 0, ',', '.') }} Ft</td>
                            <td class="text-center">
                                <a href="{{ route('orders.show', $order->order_id) }}" class="btn btn-sm btn-info text-white">
                                    Részletek
                                </a>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Jelenleg nincsenek aktív rendelések a rendszerben.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Lapozás --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection