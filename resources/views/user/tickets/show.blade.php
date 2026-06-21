<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pesanan') }}
        </h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap');
        .receipt-font { font-family: 'Courier Prime', 'Courier New', monospace; }
        .dashed-divider { border: none; border-top: 2px dashed #d1d5db; }
        .receipt-row { display: flex; justify-content: space-between; align-items: flex-start; padding: 4px 0; }
        .stamp-active  { border: 3px solid #16a34a; color: #16a34a; transform: rotate(-12deg); }
        .stamp-expired { border: 3px solid #dc2626; color: #dc2626; transform: rotate(-12deg); }
        .stamp-used    { border: 3px solid #2563eb; color: #2563eb; transform: rotate(-12deg); }
        .receipt-stamp { display: inline-block; padding: 6px 16px; font-family: 'Courier Prime', monospace; font-weight: 700; font-size: 1.1rem; letter-spacing: 0.15em; text-transform: uppercase; border-radius: 4px; opacity: 0.85; }
        @media print { .no-print { display: none !important; } }
    </style>

    <div class="py-10">
        <div class="max-w-md mx-auto px-4">

            {{-- Back button --}}
            <div class="mb-6 no-print">
                <a href="{{ route('tickets.hub') }}" class="inline-flex items-center gap-2 text-sm font-medium text-amber-700 hover:text-amber-900 bg-white px-4 py-2 rounded-full shadow-sm border border-amber-200 hover:shadow-md transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Kembali ke Pesanan & Pembayaran
                </a>
            </div>

            {{-- RECEIPT CARD --}}
            <div class="bg-white shadow-2xl rounded-t-2xl overflow-visible" style="box-shadow: 0 20px 60px rgba(0,0,0,0.15);">

                {{-- Store Header --}}
                <div class="bg-gradient-to-br from-amber-500 to-orange-600 px-6 pt-8 pb-6 text-center rounded-t-2xl">
                    <div class="text-amber-100 text-xs tracking-[0.3em] uppercase font-semibold opacity-80 mb-2">Risol Mayo Premium</div>
                    <div class="receipt-font text-white text-3xl font-bold tracking-wide mb-1">🥐 STRUK PESANAN</div>
                    <div class="text-amber-100 text-xs tracking-widest">— Dapur Utama —</div>
                    @if($ticket->order && $ticket->order->event)
                    <div class="mt-3 text-amber-100 text-xs">📍 {{ $ticket->order->event->location ?? 'Dapur Utama' }}</div>
                    @endif
                </div>

                {{-- RECEIPT BODY --}}
                <div class="receipt-font bg-amber-50 bg-opacity-30 px-6 py-5">

                    {{-- Order code --}}
                    <div class="text-center mb-4">
                        <div class="text-gray-500 text-xs tracking-widest uppercase mb-1">No. Pesanan</div>
                        <div class="text-gray-900 font-bold text-xl tracking-wider">#{{ $ticket->code }}</div>
                        <div class="text-gray-400 text-xs mt-1">{{ $ticket->created_at->format('d M Y, H:i') }} WIB</div>
                    </div>

                    <hr class="dashed-divider my-3">

                    {{-- Menu Item --}}
                    @if($ticket->order && $ticket->order->event)
                    <div class="mb-3">
                        <div class="text-gray-400 text-xs uppercase tracking-widest mb-2">Item Pesanan</div>
                        <div class="receipt-row">
                            <div class="flex-1 pr-3">
                                <div class="text-gray-900 font-bold text-sm leading-snug">{{ $ticket->order->event->title }}</div>
                                <div class="text-gray-400 text-xs mt-0.5">Menu Spesial</div>
                            </div>
                            <div class="text-right text-xs text-gray-500">1 pkt</div>
                        </div>
                    </div>
                    <hr class="dashed-divider my-3">
                    @endif

                    {{-- Detail rows --}}
                    <div class="space-y-2 mb-3">
                        <div class="text-gray-400 text-xs uppercase tracking-widest mb-2">Detail</div>

                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Kode Pesanan</span>
                            <span class="text-gray-900 font-bold text-xs">{{ $ticket->code }}</span>
                        </div>

                        @if($ticket->order)
                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">No. Pembayaran</span>
                            <span class="text-gray-900 font-semibold text-xs">{{ $ticket->order->order_number ?? '—' }}</span>
                        </div>
                        @endif

                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Tanggal Rilis</span>
                            <span class="text-gray-900 font-semibold text-xs">
                                @if($ticket->event_date)
                                    {{ $ticket->event_date->format('d M Y, H:i') }}
                                @elseif($ticket->order && $ticket->order->event)
                                    {{ \Carbon\Carbon::parse($ticket->order->event->date)->format('d M Y, H:i') }}
                                @else
                                    —
                                @endif
                            </span>
                        </div>

                        @if($ticket->order && $ticket->order->event)
                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Dapur</span>
                            <span class="text-gray-900 font-semibold text-xs text-right" style="max-width:55%">{{ $ticket->order->event->location }}</span>
                        </div>
                        @endif

                        @if($ticket->order && $ticket->order->total_amount)
                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Total Bayar</span>
                            <span class="text-gray-900 font-bold">Rp {{ number_format($ticket->order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        @endif

                        @if($ticket->is_used && $ticket->used_at)
                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Diambil Pada</span>
                            <span class="text-gray-900 font-semibold text-xs">{{ $ticket->used_at->format('d M Y, H:i') }}</span>
                        </div>
                        @endif
                    </div>

                    <hr class="dashed-divider my-3">

                    {{-- Status stamp --}}
                    <div class="flex items-center justify-between my-3">
                        <div class="text-gray-400 text-xs uppercase tracking-widest">Status</div>
                        <div>
                            @if($ticket->is_used)
                                <span class="receipt-stamp stamp-used">✓ SELESAI</span>
                            @elseif($ticket->event_date && $ticket->event_date < now())
                                <span class="receipt-stamp stamp-expired">✗ EXPIRED</span>
                            @else
                                <span class="receipt-stamp stamp-active">✓ AKTIF</span>
                            @endif
                        </div>
                    </div>

                    <hr class="dashed-divider my-3">

                    {{-- QR Code --}}
                    <div class="text-center py-4">
                        <div class="text-gray-400 text-xs uppercase tracking-widest mb-3">Scan untuk Verifikasi</div>
                        <div class="inline-block p-3 border-2 border-dashed border-amber-300 rounded-xl bg-white">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($ticket->code) }}&bgcolor=ffffff&color=1f2937&margin=4"
                                 alt="QR Pesanan" class="w-40 h-40 mx-auto">
                        </div>

                        {{-- Barcode sim --}}
                        <div class="flex items-end justify-center gap-px mt-4" style="height:48px">
                            @foreach([2,3,1,2,4,1,3,2,1,3,2,4,1,2,3,1,4,2,3,1,2,3,2,4,1,3,2,1,3,2,4] as $i => $w)
                            <div style="width:{{ $w }}px; height:{{ 28 + ($i % 3) * 7 }}px; background:#1f2937; border-radius:1px;"></div>
                            @endforeach
                        </div>
                        <div class="receipt-font text-[10px] text-gray-500 tracking-[0.25em] mt-1">
                            {{ implode(' ', str_split($ticket->code, 4)) }}
                        </div>
                    </div>

                    <hr class="dashed-divider my-3">

                    {{-- Footer --}}
                    <div class="text-center py-3">
                        <p class="text-gray-400 text-xs leading-5">
                            Tunjukkan struk ini kepada penjual<br>saat mengambil pesanan Anda 🥐
                        </p>
                        <div class="text-2xl mt-2">⭐⭐⭐⭐⭐</div>
                        <p class="text-gray-300 text-[10px] mt-1 tracking-widest uppercase">Terima kasih sudah memesan!</p>
                    </div>

                </div>

                {{-- Perforated bottom --}}
                <div class="relative mx-4">
                    <div class="flex justify-between">
                        @for($i = 0; $i < 22; $i++)
                        <div class="w-3 h-3 bg-gray-100 rounded-full -mt-1.5 -mb-1.5 relative z-10"></div>
                        @endfor
                    </div>
                    <hr class="dashed-divider" style="margin-top:-6px; margin-bottom:-6px;">
                </div>

                {{-- Action Buttons --}}
                <div class="bg-gray-50 px-6 py-5 flex flex-col sm:flex-row gap-3 justify-center items-center rounded-b-2xl no-print">
                    <button onclick="window.print();"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border-2 border-amber-400 text-amber-700 font-semibold text-sm rounded-xl hover:bg-amber-50 transition-all shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" />
                        </svg>
                        Cetak Struk
                    </button>
                    <a href="{{ route('tickets.hub') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold text-sm rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                        </svg>
                        Pesanan & Pembayaran
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>