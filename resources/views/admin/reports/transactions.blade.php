@extends('layouts.admin')

@section('header')
    Laporan Transaksi & Komisi
@endsection

@section('content')
    <div class="mb-6">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Laporan Transaksi</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Ringkasan pesanan risol, cek pembayaran, dan lihat rincian pengiriman
                </p>
            </div>
            <a href="{{ route('admin.reports.export') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                Export Excel
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="text-sm font-medium text-gray-500">Total Pesanan</div>
            <div class="text-3xl font-semibold">{{ $totalTransactions ?? 0 }}</div>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="text-sm font-medium text-gray-500">Total Pendapatan</div>
            <div class="text-3xl font-semibold">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="text-sm font-medium text-gray-500">Total Komisi (10%)</div>
            <div class="text-3xl font-semibold">Rp {{ number_format($totalCommission ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg mb-6 p-4">
        <form action="{{ route('admin.reports.transactions') }}" method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                    placeholder="No. pesanan / nama / email..."
                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div class="w-full sm:w-auto">
                <label for="event" class="block text-sm font-medium text-gray-700 mb-1">Menu</label>
                <select name="event" id="event" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Menu</option>
                    @foreach($events ?? [] as $event)
                        <option value="{{ $event->id }}" {{ request('event') == $event->id ? 'selected' : '' }}>{{ $event->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full sm:w-auto">
                <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1">Status Bayar</label>
                <select name="payment_status" id="payment_status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="processing" {{ request('payment_status') === 'processing' ? 'selected' : '' }}>Diproses</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <div class="w-full sm:w-auto">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                <div class="flex items-center gap-2">
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <span>-</span>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">Filter</button>
            </div>
        </form>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pesanan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pembeli</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Menu</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penjual</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Komisi</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($transactions ?? [] as $transaction)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm font-medium text-gray-900">
                                {{ $transaction->order_number ?? '#'.$transaction->id }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $transaction->user->name ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $transaction->user->email ?? '' }}</div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-900">{{ $transaction->event->title ?? 'N/A' }}</td>
                            <td class="px-4 py-4 text-sm text-gray-900">{{ $transaction->event->user->name ?? 'N/A' }}</td>
                            <td class="px-4 py-4 text-sm text-gray-900">{{ $transaction->item_qty ?? 0 }}</td>
                            <td class="px-4 py-4 text-sm font-medium text-gray-900">
                                Rp {{ number_format($transaction->total_amount ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-600">
                                Rp {{ number_format($transaction->commission_amount ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500 whitespace-nowrap">
                                {{ $transaction->created_at?->format('d M Y H:i') }}
                            </td>
                            <td class="px-4 py-4">
                                @php $ps = $transaction->payment_status ?? 'pending'; @endphp
                                @if($ps === 'paid')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Lunas</span>
                                @elseif($ps === 'processing')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Diproses</span>
                                @elseif($ps === 'pending')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Menunggu</span>
                                @elseif(in_array($ps, ['failed', 'cancelled']))
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ ucfirst($ps) }}</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $ps }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right text-sm whitespace-nowrap">
                                <button type="button" onclick="showOrderDetail({{ $transaction->id }})" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                    Detail & Cek Bayar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-6 py-8 text-center text-gray-500">Tidak ada data pesanan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200">
            @if(isset($transactions) && method_exists($transactions, 'links'))
                {{ $transactions->links() }}
            @endif
        </div>
    </div>

    {{-- Modal detail & verifikasi pembayaran --}}
    <div class="hidden fixed z-50 inset-0 overflow-y-auto" id="orderDetailModal">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75" onclick="closeOrderDetail()"></div>
            <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Rincian Pesanan</h3>
                        <button type="button" onclick="closeOrderDetail()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
                    </div>
                    <div id="orderDetails">
                        <div class="flex justify-center py-8 text-gray-500">Memuat...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        let currentOrderId = null;

        function paymentBadge(status) {
            const map = {
                paid: '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Lunas</span>',
                processing: '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Diproses</span>',
                pending: '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Menunggu</span>',
                failed: '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Gagal</span>',
                cancelled: '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Dibatalkan</span>',
            };
            return map[status] || status;
        }

        function formatRp(n) {
            return 'Rp ' + parseFloat(n || 0).toLocaleString('id-ID');
        }

        function showOrderDetail(orderId) {
            currentOrderId = orderId;
            document.getElementById('orderDetailModal').classList.remove('hidden');
            document.getElementById('orderDetails').innerHTML = '<div class="flex justify-center py-8 text-gray-500">Memuat...</div>';

            fetch(`{{ url('/admin/reports/transactions') }}/${orderId}/detail`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => renderOrderDetail(data))
            .catch(() => {
                document.getElementById('orderDetails').innerHTML = '<p class="text-red-600 text-center">Gagal memuat detail pesanan.</p>';
            });
        }

        function renderOrderDetail(data) {
            const o = data.order;
            let itemsHtml = '';
            data.items.forEach(item => {
                itemsHtml += `<tr>
                    <td class="py-2 text-sm">${item.name}</td>
                    <td class="py-2 text-sm text-center">${item.quantity}</td>
                    <td class="py-2 text-sm text-right">${formatRp(item.price)}</td>
                    <td class="py-2 text-sm text-right font-medium">${formatRp(item.subtotal)}</td>
                </tr>`;
            });

            const methodLabel = o.payment_method === 'cod' ? 'COD (bayar saat terima)' : (o.payment_method || 'Menunggu konfirmasi');

            let proofHtml = '';
            if (data.payment && data.payment.proof_of_payment) {
                proofHtml = `<p class="mt-2"><a href="${data.payment.proof_of_payment}" target="_blank" class="text-indigo-600 hover:underline text-sm">Lihat bukti transfer</a></p>`;
            }

            document.getElementById('orderDetails').innerHTML = `
                <div class="space-y-5 text-sm">
                    <div class="grid grid-cols-2 gap-3 bg-gray-50 rounded-lg p-4">
                        <div><span class="text-gray-500">No. Pesanan</span><p class="font-semibold">${o.order_number}</p></div>
                        <div><span class="text-gray-500">Tanggal</span><p class="font-semibold">${new Date(o.created_at).toLocaleString('id-ID')}</p></div>
                        <div><span class="text-gray-500">Menu</span><p class="font-semibold">${data.menu}</p></div>
                        <div><span class="text-gray-500">Penjual</span><p class="font-semibold">${data.seller}</p></div>
                        <div><span class="text-gray-500">Akun</span><p>${data.customer.account_name}<br><span class="text-gray-500">${data.customer.account_email}</span></p></div>
                        <div><span class="text-gray-500">Status bayar</span><p class="mt-1" id="modalPaymentBadge">${paymentBadge(o.payment_status)}</p></div>
                    </div>

                    <div class="border rounded-lg p-4">
                        <h4 class="font-semibold text-gray-800 mb-2">Data Pengiriman</h4>
                        <p class="font-medium">${data.customer.name}</p>
                        <p class="text-gray-600">WA: ${data.customer.phone}</p>
                        <p class="mt-2 whitespace-pre-line text-gray-800">${data.customer.address}</p>
                        ${data.customer.address_notes ? `<p class="text-gray-500 mt-1">Catatan: ${data.customer.address_notes}</p>` : ''}
                        ${data.customer.maps_link ? `<p class="mt-2"><a href="${data.customer.maps_link}" target="_blank" class="text-indigo-600 hover:underline">Google Maps</a></p>` : ''}
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-800 mb-2">Item Pesanan</h4>
                        <table class="w-full">
                            <thead><tr class="text-xs text-gray-500 uppercase border-b">
                                <th class="text-left py-2">Paket</th><th class="text-center py-2">Qty</th>
                                <th class="text-right py-2">Harga</th><th class="text-right py-2">Subtotal</th>
                            </tr></thead>
                            <tbody>${itemsHtml}</tbody>
                            <tfoot>
                                <tr class="border-t"><td colspan="3" class="py-2 text-right text-gray-600">Subtotal item</td>
                                    <td class="py-2 text-right">${formatRp(o.items_subtotal)}</td></tr>
                                <tr><td colspan="3" class="py-2 text-right font-bold">Total pesanan</td>
                                    <td class="py-2 text-right font-bold text-indigo-700">${formatRp(o.total_amount)}</td></tr>
                            </tfoot>
                        </table>
                        <p class="mt-2 text-gray-600">Metode: ${methodLabel}</p>
                        ${proofHtml}
                    </div>

                    <div class="border-t pt-4 bg-amber-50 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-800 mb-3">Verifikasi Pembayaran</h4>
                        <p class="text-gray-600 mb-3 text-xs">Ubah status setelah konfirmasi via WhatsApp / bukti transfer.</p>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="updatePayment('processing')" class="px-3 py-1.5 text-xs font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700">Tandai Diproses</button>
                            <button type="button" onclick="updatePayment('paid')" class="px-3 py-1.5 text-xs font-medium rounded-md bg-green-600 text-white hover:bg-green-700">Konfirmasi Lunas</button>
                            <button type="button" onclick="updatePayment('pending')" class="px-3 py-1.5 text-xs font-medium rounded-md bg-amber-500 text-white hover:bg-amber-600">Kembalikan Menunggu</button>
                            <button type="button" onclick="updatePayment('cancelled')" class="px-3 py-1.5 text-xs font-medium rounded-md bg-red-600 text-white hover:bg-red-700">Batalkan</button>
                        </div>
                        <p id="updateStatusMsg" class="mt-2 text-sm hidden"></p>
                    </div>
                </div>
            `;
        }

        function updatePayment(status) {
            if (!currentOrderId) return;
            const msg = document.getElementById('updateStatusMsg');
            msg.classList.remove('hidden', 'text-green-600', 'text-red-600');
            msg.textContent = 'Menyimpan...';
            msg.className = 'mt-2 text-sm text-gray-600';

            fetch(`{{ url('/admin/reports/transactions') }}/${currentOrderId}/payment-status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ payment_status: status }),
            })
            .then(r => r.json().then(body => ({ ok: r.ok, body })))
            .then(({ ok, body }) => {
                if (!ok) throw new Error(body.message || 'Gagal memperbarui');
                msg.textContent = body.message || 'Berhasil diperbarui.';
                msg.className = 'mt-2 text-sm text-green-600';
                const badge = document.getElementById('modalPaymentBadge');
                if (badge) badge.innerHTML = paymentBadge(body.payment_status);
                setTimeout(() => window.location.reload(), 1200);
            })
            .catch(e => {
                msg.textContent = e.message || 'Gagal memperbarui status.';
                msg.className = 'mt-2 text-sm text-red-600';
            });
        }

        function closeOrderDetail() {
            document.getElementById('orderDetailModal').classList.add('hidden');
            currentOrderId = null;
        }
    </script>
@endsection
