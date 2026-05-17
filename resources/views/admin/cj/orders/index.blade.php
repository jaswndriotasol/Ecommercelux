@extends('admin.layouts.admin')

@section('admin_content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">CJ Orders</h1>
            <p class="text-sm text-gray-500">Track and manage dropshipping orders.</p>
        </div>
        <form action="{{ route('admin.cj.orders.sync') }}" method="POST">
            @csrf
            <button class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold text-white transition-all" style="background:#e8353b">
                <i class="fas fa-sync-alt"></i> Sync All Statuses
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-[11px] uppercase tracking-wider font-bold text-gray-500">
                        <th class="px-6 py-4">Order</th>
                        <th class="px-6 py-4">CJ Order ID</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Tracking</th>
                        <th class="px-6 py-4">Submitted</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($cjOrders as $cjOrder)
                    <tr class="hover:bg-gray-50 transition-all">
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.orders.show', $cjOrder->order_id) }}" class="text-sm font-bold hover:text-primary transition-all">
                                #{{ $cjOrder->order->order_number ?? $cjOrder->order_id }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ $cjOrder->cj_order_id ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $cjOrder->order->customer_name ?? '—' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase
                                @if($cjOrder->status === 'delivered') bg-green-50 text-green-600
                                @elseif($cjOrder->status === 'shipped') bg-purple-50 text-purple-600
                                @elseif($cjOrder->status === 'processing') bg-yellow-50 text-yellow-600
                                @elseif($cjOrder->status === 'canceled') bg-red-50 text-red-500
                                @else bg-blue-50 text-blue-600 @endif">
                                {{ $cjOrder->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($cjOrder->tracking_number)
                            <div>
                                <p class="text-xs font-mono font-bold text-gray-700">{{ $cjOrder->tracking_number }}</p>
                                <p class="text-[10px] text-gray-400">{{ $cjOrder->carrier }}</p>
                            </div>
                            @else
                            <span class="text-xs text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $cjOrder->submitted_at?->format('d M, Y') ?? '—' }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.cj.orders.show', $cjOrder) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-blue-50 hover:text-blue-500 transition-all text-xs">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!$cjOrder->cj_order_id)
                                <form action="{{ route('admin.cj.orders.submit', $cjOrder->order_id) }}" method="POST">
                                    @csrf
                                    <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-green-50 hover:text-green-500 transition-all text-xs" title="Submit to CJ">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <i class="fas fa-truck text-4xl text-gray-200 mb-3 block"></i>
                            <p class="text-gray-400">No CJ orders yet.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-50">{{ $cjOrders->links() }}</div>
    </div>
</div>
@endsection
