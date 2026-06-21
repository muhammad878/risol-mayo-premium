@extends('frontend.layouts.app')

@section('title', 'Checkout - Risol Mayo Premium')

@section('content')
<div class="bg-slate-50 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gradient mb-2">Checkout</h1>
                <p class="text-gray-600">Lengkapi data pengiriman untuk menyelesaikan pesanan risol Anda</p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('checkout.process') }}" method="post" id="checkout-form">
                @csrf
                <input type="hidden" name="event_id" value="{{ isset($primaryEvent) && $primaryEvent ? $primaryEvent->id : '' }}">
                <input type="hidden" name="total" id="final_total" value="{{ $total }}">
                <input type="hidden" name="payment_method" value="midtrans">

                <!-- Ringkasan Pesanan -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-800">Ringkasan Pesanan</h2>
                    </div>
                    <div class="p-6">
                        <div class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Menu</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Harga</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Jumlah</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-700 uppercase tracking-wider">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @php $calculatedSubtotal = 0; @endphp
                                    @foreach($cartItems as $item)
                                        @php
                                            $itemPrice = (float)($item['price'] ?? 0);
                                            $itemQuantity = (int)($item['quantity'] ?? 0);
                                            $itemSubtotal = $itemPrice * $itemQuantity;
                                            $calculatedSubtotal += $itemSubtotal;
                                            $ticketName = $item['ticket_name'] ?? 'Paket';
                                            $eventTitle = isset($item['event']) ? ($item['event']->title ?? 'Menu') : 'Menu';
                                        @endphp
                                        <tr>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $eventTitle }}</div>
                                                <div class="text-sm text-gray-600">{{ $ticketName }}</div>
                                            </td>
                                            <td class="px-6 py-4 text-center text-sm">Rp {{ number_format($itemPrice, 0, ',', '.') }}</td>
                                            <td class="px-6 py-4 text-center text-sm">{{ $itemQuantity }}</td>
                                            <td class="px-6 py-4 text-right text-sm font-medium">Rp {{ number_format($itemSubtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @php
                            $calculatedTax = 0;
                            $calculatedServiceFee = isset($serviceFee) ? $serviceFee : 5000;
                            $calculatedTotal = $calculatedSubtotal + $calculatedTax + $calculatedServiceFee;
                        @endphp

                        <div class="mt-6 space-y-3 bg-gray-50 p-4 rounded-lg">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium">Rp {{ number_format($calculatedSubtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Biaya Layanan</span>
                                <span class="font-medium">Rp {{ number_format($calculatedServiceFee, 0, ',', '.') }}</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3 flex justify-between font-bold">
                                <span>Total</span>
                                <span class="text-gradient text-xl">Rp {{ number_format($calculatedTotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Pengiriman -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-800">Data Pengiriman</h2>
                        <p class="text-sm text-gray-500 mt-1">Alamat ini akan diteruskan ke penjual untuk pengantaran pesanan</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label for="buyer_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="buyer_name" name="buyer_name" value="{{ old('buyer_name', auth()->user()->name ?? '') }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600"
                                placeholder="Nama penerima pesanan">
                        </div>

                        <div>
                            <label for="buyer_phone" class="block text-sm font-medium text-gray-700 mb-1">No. WhatsApp <span class="text-red-500">*</span></label>
                            <input type="tel" id="buyer_phone" name="buyer_phone" value="{{ old('buyer_phone') }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600"
                                placeholder="08xxxxxxxxxx">
                            <p class="text-xs text-gray-500 mt-1">Penjual akan menghubungi Anda untuk konfirmasi pesanan</p>
                        </div>

                        <div>
                            <label for="delivery_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea id="delivery_address" name="delivery_address" rows="3" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600"
                                placeholder="Jl., RT/RW, kelurahan, kecamatan, kota">{{ old('delivery_address') }}</textarea>
                        </div>

                        <div>
                            <label for="address_notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan Alamat <span class="text-gray-400">(opsional)</span></label>
                            <textarea id="address_notes" name="address_notes" rows="2"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600"
                                placeholder="Patokan rumah, warna pagar, lantai, dll.">{{ old('address_notes') }}</textarea>
                        </div>

                        <div>
                            <label for="maps_link" class="block text-sm font-medium text-gray-700 mb-1">Link Google Maps <span class="text-gray-400">(opsional)</span></label>
                            <input type="url" id="maps_link" name="maps_link" value="{{ old('maps_link') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600"
                                placeholder="https://maps.google.com/...">
                            <p class="text-xs text-gray-500 mt-1">Salin link share lokasi dari Google Maps agar driver lebih mudah menemukan alamat</p>
                        </div>
                    </div>
                </div>

                <!-- Info Pembayaran via Midtrans -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-8 text-sm text-blue-900 flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mt-0.5 flex-shrink-0 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    <div>
                        <strong class="block mb-1">Pembayaran Aman via Midtrans</strong>
                        Setelah klik "Bayar Sekarang", jendela pembayaran Midtrans akan muncul. Anda dapat membayar menggunakan Transfer Bank, GoPay, OVO, Dana, QRIS, atau kartu kredit.
                    </div>
                </div>

                <!-- Error dari AJAX -->
                <div id="payment-error" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                    <span id="payment-error-msg"></span>
                </div>

                <div class="flex justify-center">
                    <button type="submit" id="pay-btn"
                        class="px-10 py-4 bg-gradient-primary text-white font-bold rounded-full hover:shadow-xl transition-all text-lg flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        Bayar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Midtrans Snap JS --}}
@if(config('midtrans.is_production'))
    <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
@else
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('final_total').value = {{ $calculatedTotal ?? ($total ?? 0) }};

        const form     = document.getElementById('checkout-form');
        const payBtn   = document.getElementById('pay-btn');
        const errorBox = document.getElementById('payment-error');
        const errorMsg = document.getElementById('payment-error-msg');

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            errorBox.classList.add('hidden');

            const name    = document.getElementById('buyer_name').value.trim();
            const phone   = document.getElementById('buyer_phone').value.trim();
            const address = document.getElementById('delivery_address').value.trim();

            if (!name || !phone || !address) {
                showError('Harap isi Nama Lengkap, No. WhatsApp, dan Alamat Lengkap.');
                return;
            }

            payBtn.disabled = true;
            payBtn.innerHTML = '<svg class="animate-spin w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...';

            const formData = new FormData(form);

            // Step 1: Simpan pesanan ke server
            fetch('{{ route('checkout.process') }}', {
                method: 'POST',
                body: formData,
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
            })
            .then(function(res) {
                if (!res.ok) {
                    return res.json().then(function(errData) {
                        throw new Error(errData.message || errData.error || 'Gagal menyimpan pesanan.');
                    }).catch(function() {
                        throw new Error('Gagal menyimpan pesanan (Server Error).');
                    });
                }
                // Step 2: Minta Snap Token dari Midtrans
                return fetch('{{ route('midtrans.snap-token') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                });
            })
            .then(function(res) { 
                return res.json().then(function(data) {
                    if (!res.ok) {
                        // Laravel error wrapper atau custom error kita
                        throw new Error(data.error || data.message || 'Terjadi kesalahan sistem.');
                    }
                    return data;
                });
            })
            .then(function(data) {
                if (!data.snap_token) {
                    throw new Error('Snap token tidak ditemukan dari server.');
                }

                // Step 3: Buka popup Midtrans Snap
                snap.pay(data.snap_token, {
                    onSuccess: function() {
                        window.location.href = '{{ route('checkout.success') }}';
                    },
                    onPending: function() {
                        window.location.href = '{{ route('checkout.success') }}';
                    },
                    onError: function() {
                        showError('Pembayaran gagal. Silakan coba lagi.');
                        resetButton();
                    },
                    onClose: function() {
                        showError('Anda menutup jendela pembayaran. Klik "Bayar Sekarang" untuk melanjutkan.');
                        resetButton();
                    }
                });
            })
            .catch(function(err) {
                showError('Terjadi kesalahan: ' + err.message);
                resetButton();
            });
        });

        function showError(msg) {
            errorMsg.textContent = msg;
            errorBox.classList.remove('hidden');
            errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function resetButton() {
            payBtn.disabled = false;
            payBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg> Bayar Sekarang';
        }
    });
</script>
@endsection
