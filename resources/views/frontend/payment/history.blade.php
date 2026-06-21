@extends('frontend.layouts.app')

@section('title', 'Pesanan Saya - Risol Mayo Premium')

@section('content')
<div class="bg-slate-50 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gradient mb-2">Pesanan Saya</h1>
                <p class="text-gray-600">Riwayat pesanan risol mayo Anda</p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">{{ session('success') }}</div>
            @endif

            @if(isset($error))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">{{ $error }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-4 text-center">
                    <div class="text-sm text-gray-500">Total Pesanan</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $ordersCount ?? 0 }}</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-4 text-center">
                    <div class="text-sm text-gray-500">Menunggu</div>
                    <div class="text-2xl font-bold text-amber-600">{{ $pendingCount ?? 0 }}</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-4 text-center">
                    <div class="text-sm text-gray-500">Selesai</div>
                    <div class="text-2xl font-bold text-green-600">{{ $paidCount ?? 0 }}</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800">Daftar Pesanan</h2>
                </div>

                @if(isset($orders) && $orders->isNotEmpty())
                    <div class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                            @php $delivery = $order->delivery ?? []; @endphp
                            <div class="p-6 hover:bg-gray-50">
                                <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-3 mb-4">
                                    <div>
                                        <p class="text-lg font-semibold text-gray-900">
                                            #{{ $order->order_number ?? $order->id }}
                                        </p>
                                        <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                        @if($order->event)
                                            <p class="text-sm text-primary-600 font-medium mt-1">{{ $order->event->title }}</p>
                                        @endif
                                    </div>
                                    <div>
                                        @if($order->payment_status === 'paid')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>
                                        @elseif($order->payment_status === 'processing')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Diproses</span>
                                        @elseif($order->payment_status === 'pending')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Menunggu Konfirmasi</span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($order->payment_status ?? 'pending') }}</span>
                                        @endif
                                    </div>
                                </div>

                                @if(!empty($delivery))
                                <div class="bg-slate-50 rounded-lg p-4 mb-4 text-sm">
                                    <p class="font-medium text-gray-800 mb-1">Pengiriman ke:</p>
                                    <p>{{ $delivery['buyer_name'] ?? '-' }} · {{ $delivery['buyer_phone'] ?? '-' }}</p>
                                    <p class="text-gray-700 mt-1 whitespace-pre-line">{{ $delivery['delivery_address'] ?? '-' }}</p>
                                    @if(!empty($delivery['address_notes']))
                                        <p class="text-gray-500 mt-1">Catatan: {{ $delivery['address_notes'] }}</p>
                                    @endif
                                </div>
                                @endif

                                @if($order->items && $order->items->isNotEmpty())
                                <div class="mb-3">
                                    <p class="text-sm font-medium text-gray-500 mb-2">Item pesanan:</p>
                                    <ul class="space-y-2">
                                        @foreach($order->items as $item)
                                            <li class="flex justify-between text-sm border border-gray-100 rounded-lg px-3 py-2">
                                                <span>
                                                    {{ $item->ticket->ticket_type ?? 'Paket' }}
                                                    <span class="text-gray-500">× {{ $item->quantity }}</span>
                                                </span>
                                                <span class="font-medium">Rp {{ number_format($item->subtotal ?? ($item->price * $item->quantity), 0, ',', '.') }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif

                                <div class="flex justify-between items-center pt-2 border-t border-gray-100">
                                    <span class="text-sm text-gray-600">
                                        @if(($order->payment_method ?? '') === 'cod')
                                            Bayar saat terima (COD)
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'Menunggu')) }}
                                        @endif
                                    </span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-12 text-center">
                        <p class="text-gray-600 mb-4">Anda belum memiliki pesanan.</p>
                        <a href="{{ route('events') }}" class="inline-flex items-center px-5 py-2 bg-gradient-primary text-white rounded-full hover:shadow-lg">
                            Lihat Menu Risol
                        </a>
                    </div>
                @endif
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('home') }}" class="text-primary-600 hover:underline">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
