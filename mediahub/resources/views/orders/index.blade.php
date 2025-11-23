@extends('layouts.app') 

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">📦 Rendelések Áttekintése</h1>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->order_id }}</td>
                    <td>
                        <a href="{{ route('orders.show', $order->order_id) }}" class="btn btn-sm btn-info text-white">
                            Részletek
                        </a>
                    </td>
                </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Jelenleg nincsenek rendelések.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="d-flex justify-content-center">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection