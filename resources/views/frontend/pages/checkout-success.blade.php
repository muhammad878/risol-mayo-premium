@extends('frontend.layouts.app')

@section('title', 'Pesanan Berhasil - Risol Mayo Premium')

@section('content')
@php
    $delivery = session('checkout_delivery', []);
    $items = session('checkout_items', []);
    $status = session('checkout_payment_status', 'MENUNGGU KONFIRMASI');
    $isPaid = stripos($status, 'LUNAS') !== false || stripos($status, 'paid') !== false;
@endphp

<div class="bg-slate-50 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="text-center p-8 bg-gradient-primary text-white">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary-600" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold mb-2">Pesanan Berhasil!</h1>
                <p class="text-lg">Terima kasih, pesanan risol Anda sudah kami terima</p>
            </div>

            <div class="p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Detail Pesanan</h2>
                    <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                        <p class="text-gray-600">
                            <span class="font-medium text-gray-800">No. Pesanan:</span>
                            #{{ session('checkout_order_number') ?? '-' }}
                        </p>
                        <span class="px-4 py-1 rounded-full text-white text-sm font-medium {{ $isPaid ? 'bg-green-500' : 'bg-amber-500' }}">
                            {{ $status }}
                        </span>
                    </div>
                    <p class="text-gray-600 mb-1">
                        <span class="font-medium text-gray-800">Tanggal:</span>
                        {{ session('checkout_date') ?? now()->format('d F Y, H:i') }}
                    </p>
                    <p class="text-gray-600">
                        <span class="font-medium text-gray-800">Pembayaran:</span>
                        Menunggu konfirmasi penjual (via WhatsApp)
                    </p>
                </div>

                @if(!empty($delivery))
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
                    <h3 class="font-bold text-gray-800 mb-2">Alamat Pengiriman</h3>
                    <p class="text-gray-800 font-medium">{{ $delivery['buyer_name'] ?? '-' }}</p>
                    <p class="text-gray-600 text-sm">WA: {{ $delivery['buyer_phone'] ?? '-' }}</p>
                    <p class="text-gray-700 mt-2 whitespace-pre-line">{{ $delivery['delivery_address'] ?? '-' }}</p>
                    @if(!empty($delivery['address_notes']))
                        <p class="text-gray-600 text-sm mt-2"><span class="font-medium">Catatan:</span> {{ $delivery['address_notes'] }}</p>
                    @endif
                    @if(!empty($delivery['maps_link']))
                        <p class="mt-2">
                            <a href="{{ $delivery['maps_link'] }}" target="_blank" class="text-primary-600 hover:underline text-sm">Buka lokasi di Google Maps</a>
                        </p>
                    @endif
                </div>
                @endif

                <div class="border rounded-lg overflow-hidden mb-6">
                    <div class="bg-gray-50 p-4 border-b">
                        <h3 class="font-bold text-gray-800">Ringkasan Menu</h3>
                    </div>
                    <div class="p-4 space-y-4">
                        @forelse($items as $item)
                            @php
                                $eventTitle = $item['event']->title ?? 'Menu Risol';
                                $ticketName = $item['ticket_name'] ?? 'Paket';
                                $qty = $item['quantity'] ?? 1;
                                $subtotal = $item['subtotal'] ?? 0;
                            @endphp
                            <div class="flex justify-between items-start border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $eventTitle }}</p>
                                    <p class="text-sm text-gray-600">{{ $ticketName }} × {{ $qty }}</p>
                                </div>
                                <p class="font-semibold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">Detail menu tidak tersedia di sesi ini.</p>
                        @endforelse

                        <div class="border-t pt-4 space-y-2 text-sm">
                            <div class="flex justify-between text-gray-700">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format(session('checkout_subtotal', 0), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>Biaya Layanan</span>
                                <span>Rp {{ number_format(session('checkout_service_fee', 5000), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-base pt-2 border-t">
                                <span>Total</span>
                                <span class="text-gradient">Rp {{ number_format(session('checkout_total', 0), 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8 text-sm text-blue-900">
                    Penjual akan menghubungi Anda lewat WhatsApp untuk konfirmasi pesanan dan cara pembayaran. Simpan nomor pesanan di atas.
                </div>

                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('home') }}" class="px-6 py-2 bg-gray-100 text-gray-800 rounded-full hover:bg-gray-200 transition-colors">Beranda</a>
                    @auth
                        <a href="{{ route('payment.history') }}" class="px-6 py-2 bg-primary-600 text-white rounded-full hover:bg-primary-700 transition-colors">Pesanan Saya</a>
                    @endauth
                    <a href="{{ route('events') }}" class="px-6 py-2 bg-gradient-primary text-white rounded-full hover:shadow-lg transition-all">Pesan Lagi</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
