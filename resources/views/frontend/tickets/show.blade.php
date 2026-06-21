@extends('frontend.layouts.app')

@section('title', 'Detail Pesanan - Risol Mayo Premium')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap');

    .receipt-font { font-family: 'Courier Prime', 'Courier New', monospace; }
    .receipt-paper {
        background: #fffef9;
        position: relative;
    }
    .receipt-paper::before, .receipt-paper::after {
        content: '';
        display: block;
        height: 16px;
        background-image: radial-gradient(circle at 8px 8px, #f1f5f9 6px, transparent 0);
        background-size: 16px 16px;
        background-repeat: repeat-x;
    }
    .receipt-paper::before {
        background-image: radial-gradient(circle at 8px 0px, #f1f5f9 6px, transparent 0);
        background-position: 0 bottom;
    }
    .receipt-paper::after {
        background-image: radial-gradient(circle at 8px 16px, #f1f5f9 6px, transparent 0);
        background-position: 0 top;
    }
    .dashed-divider {
        border: none;
        border-top: 2px dashed #d1d5db;
        margin: 0;
    }
    .dotted-divider {
        border: none;
        border-top: 2px dotted #d1d5db;
        margin: 0;
    }
    .receipt-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 4px 0;
    }
    .stamp-active {
        border: 3px solid #16a34a;
        color: #16a34a;
        transform: rotate(-12deg);
    }
    .stamp-expired {
        border: 3px solid #dc2626;
        color: #dc2626;
        transform: rotate(-12deg);
    }
    .stamp-used {
        border: 3px solid #2563eb;
        color: #2563eb;
        transform: rotate(-12deg);
    }
    .receipt-stamp {
        display: inline-block;
        padding: 6px 16px;
        font-family: 'Courier Prime', monospace;
        font-weight: 700;
        font-size: 1.1rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 4px;
        opacity: 0.85;
    }
    .perforated {
        position: relative;
        overflow: hidden;
    }
    .perforated::before {
        content: '';
        position: absolute;
        left: -10px;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        background: #f1f5f9;
        border-radius: 50%;
    }
    .perforated::after {
        content: '';
        position: absolute;
        right: -10px;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        background: #f1f5f9;
        border-radius: 50%;
    }
    .barcode-bars {
        display: flex;
        align-items: flex-end;
        gap: 2px;
        height: 60px;
    }
    .barcode-bars span {
        background: #1f2937;
        border-radius: 1px;
    }
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
        .print-receipt {
            box-shadow: none !important;
            max-width: 380px !important;
            margin: 0 auto !important;
        }
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 py-10">
    <div class="container mx-auto px-4">

        {{-- Back button --}}
        <div class="max-w-md mx-auto mb-6 no-print">
            <a href="{{ route('ticket.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-amber-700 hover:text-amber-900 bg-white px-4 py-2 rounded-full shadow-sm border border-amber-200 hover:shadow-md transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Daftar Pesanan
            </a>
        </div>

        @if(isset($error))
        <div class="max-w-md mx-auto mb-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm">
                {{ $error }}
            </div>
        </div>
        @endif

        @if(isset($ticket))

        {{-- ===== RECEIPT CARD ===== --}}
        <div class="max-w-md mx-auto print-receipt">
            <div class="bg-white shadow-2xl rounded-t-2xl overflow-visible" style="box-shadow: 0 20px 60px rgba(0,0,0,0.15);">

                {{-- ── Store Header ── --}}
                <div class="bg-gradient-to-br from-amber-500 to-orange-600 px-6 pt-8 pb-6 text-center rounded-t-2xl">
                    <div class="flex items-center justify-center mb-2">
                        <svg class="w-8 h-8 text-white mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/>
                        </svg>
                        <span class="text-white text-xs tracking-[0.3em] uppercase font-semibold opacity-80">Risol Mayo Premium</span>
                    </div>
                    <div class="receipt-font text-white text-3xl font-bold tracking-wide mb-1">🥐 STRUK PESANAN</div>
                    <div class="text-amber-100 text-xs tracking-widest">— Dapur Utama —</div>
                    <div class="mt-3 text-amber-100 text-xs">
                        📍 {{ isset($ticket->order->event->location) ? $ticket->order->event->location : 'Risol Mayo Premium — Dapur Utama' }}
                    </div>
                </div>

                {{-- ── Perforated edge top ── --}}
                <div class="perforated bg-gray-100 h-px mx-4 my-0 dashed-divider"></div>

                {{-- ══ RECEIPT BODY ══ --}}
                <div class="receipt-paper receipt-font px-6 py-4">

                    {{-- Order meta --}}
                    <div class="text-center mb-4">
                        <div class="text-gray-500 text-xs tracking-widest uppercase mb-1">No. Pesanan</div>
                        <div class="text-gray-900 font-bold text-lg tracking-wider">#{{ $ticket->code ?? 'N/A' }}</div>
                        <div class="text-gray-400 text-xs mt-1">
                            @if(isset($ticket->created_at))
                                {{ \Carbon\Carbon::parse($ticket->created_at)->format('d M Y, H:i') }} WIB
                            @else
                                —
                            @endif
                        </div>
                    </div>

                    <hr class="dashed-divider my-3">

                    {{-- Item --}}
                    <div class="mb-3">
                        <div class="text-gray-400 text-xs uppercase tracking-widest mb-2">Item Pesanan</div>
                        <div class="receipt-row">
                            <div class="flex-1 pr-4">
                                <div class="text-gray-900 font-bold text-sm leading-snug">
                                    {{ isset($ticket->order->event->title) ? $ticket->order->event->title : 'Risol Mayo' }}
                                </div>
                                <div class="text-gray-400 text-xs mt-0.5">
                                    @if(isset($ticket->order->event->category->name))
                                        {{ $ticket->order->event->category->name }}
                                    @else
                                        Menu Spesial
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500">1 pkt</div>
                            </div>
                        </div>
                    </div>

                    <hr class="dashed-divider my-3">

                    {{-- Order details table --}}
                    <div class="space-y-2 mb-3">
                        <div class="text-gray-400 text-xs uppercase tracking-widest mb-2">Detail</div>

                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Kode Pesanan</span>
                            <span class="text-gray-900 font-bold">{{ $ticket->code ?? 'N/A' }}</span>
                        </div>

                        @if(isset($ticket->order))
                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">No. Pembayaran</span>
                            <span class="text-gray-900 font-semibold text-xs">{{ $ticket->order->order_number ?? 'N/A' }}</span>
                        </div>
                        @endif

                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Tanggal Rilis</span>
                            <span class="text-gray-900 font-semibold text-xs">
                                @if(isset($ticket->event_date))
                                    {{ \Carbon\Carbon::parse($ticket->event_date)->format('d M Y, H:i') }}
                                @elseif(isset($ticket->order->event->date))
                                    {{ \Carbon\Carbon::parse($ticket->order->event->date)->format('d M Y, H:i') }}
                                @else
                                    —
                                @endif
                            </span>
                        </div>

                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Dapur</span>
                            <span class="text-gray-900 font-semibold text-xs text-right max-w-[55%]">
                                {{ isset($ticket->order->event->location) ? $ticket->order->event->location : 'Dapur Utama' }}
                            </span>
                        </div>

                        @if(isset($ticket->order->total_amount))
                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Total Bayar</span>
                            <span class="text-gray-900 font-bold">Rp {{ number_format($ticket->order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        @endif

                        @if(isset($ticket->used_at) && $ticket->used_at)
                        <div class="receipt-row text-sm">
                            <span class="text-gray-500">Diambil Pada</span>
                            <span class="text-gray-900 font-semibold text-xs">{{ \Carbon\Carbon::parse($ticket->used_at)->format('d M Y, H:i') }}</span>
                        </div>
                        @endif
                    </div>

                    <hr class="dashed-divider my-3">

                    {{-- Status Stamp --}}
                    <div class="flex items-center justify-between my-3">
                        <div class="text-gray-400 text-xs uppercase tracking-widest">Status</div>
                        <div>
                            @php
                                $isActive = isset($ticket->status) && $ticket->status == 'active' && (!isset($ticket->is_used) || !$ticket->is_used);
                                $isUsed   = (isset($ticket->status) && $ticket->status == 'used') || (isset($ticket->is_used) && $ticket->is_used);
                                $isExpired= isset($ticket->status) && $ticket->status == 'expired';
                            @endphp

                            @if($isActive)
                                <span class="receipt-stamp stamp-active">✓ AKTIF</span>
                            @elseif($isUsed)
                                <span class="receipt-stamp stamp-used">✓ SELESAI</span>
                            @elseif($isExpired)
                                <span class="receipt-stamp stamp-expired">✗ EXPIRED</span>
                            @else
                                <span class="receipt-stamp stamp-active">● AKTIF</span>
                            @endif
                        </div>
                    </div>

                    <hr class="dashed-divider my-3">

                    {{-- Barcode-style code (no QR) --}}
                    <div class="text-center py-4">
                        <div class="text-gray-400 text-xs uppercase tracking-widest mb-4">Kode Pengambilan</div>

                        {{-- Barcode bars --}}
                        <div class="flex items-end justify-center gap-px mb-3" style="height:64px">
                            @foreach([2,1,3,1,2,4,1,2,1,3,2,1,4,1,2,3,1,2,4,1,3,1,2,1,4,2,1,3,1,2,1,3,2,4,1,2,1,3,2,1] as $idx => $w)
                            <div style="width:{{ $w }}px; height:{{ 38 + ($idx % 4) * 7 }}px; background:#1f2937; border-radius:1px 1px 0 0;"></div>
                            @endforeach
                        </div>

                        {{-- Code number display --}}
                        <div class="bg-gray-50 border border-gray-200 rounded-lg px-6 py-3 inline-block">
                            <div class="receipt-font text-2xl font-bold text-gray-900 tracking-[0.2em]">{{ $ticket->code ?? 'N/A' }}</div>
                        </div>

                        <p class="text-gray-400 text-xs mt-3">Tunjukkan kode ini kepada penjual</p>
                    </div>

                    <hr class="dashed-divider my-3">

                    {{-- Footer text --}}
                    <div class="text-center py-2">
                        <p class="text-gray-400 text-xs leading-5">
                            Tunjukkan struk ini kepada penjual<br>
                            saat mengambil pesanan Anda 🥐
                        </p>
                        <p class="text-gray-300 text-[10px] mt-2 tracking-widest uppercase">
                            Terima kasih sudah memesan!
                        </p>
                        <div class="text-2xl mt-2">⭐⭐⭐⭐⭐</div>
                        <p class="text-gray-300 text-[10px] mt-1">risol-mayo-premium.id</p>
                    </div>

                </div>

                {{-- ── Perforated edge bottom ── --}}
                <div class="relative mx-4">
                    <div class="flex justify-between">
                        @for($i = 0; $i < 22; $i++)
                        <div class="w-3 h-3 bg-gray-100 rounded-full -mt-1.5 -mb-1.5 relative z-10"></div>
                        @endfor
                    </div>
                    <hr class="dashed-divider" style="margin-top:-6px; margin-bottom:-6px;">
                </div>

                {{-- ── Action Buttons ── --}}
                <div class="bg-gray-50 px-6 py-5 flex flex-col sm:flex-row gap-3 justify-center items-center rounded-b-2xl no-print">
                    <button onclick="window.print();"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border-2 border-amber-400 text-amber-700 font-semibold text-sm rounded-xl hover:bg-amber-50 transition-all shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" />
                        </svg>
                        Cetak Struk
                    </button>

                    <a href="{{ route('ticket.index') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold text-sm rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Daftar Pesanan
                    </a>
                </div>
            </div>
        </div>

        @else

        {{-- ── Not Found State ── --}}
        <div class="max-w-md mx-auto">
            <div class="bg-white rounded-2xl shadow-xl p-10 text-center">
                <div class="text-6xl mb-4">🥐</div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Pesanan Tidak Ditemukan</h3>
                <p class="text-gray-500 text-sm mb-6">Pesanan yang Anda cari tidak ditemukan atau sudah tidak tersedia.</p>
                <a href="{{ route('ticket.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold text-sm rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    Kembali ke Daftar Pesanan
                </a>
            </div>
        </div>

        @endif

    </div>
</div>
@endsection