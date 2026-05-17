@extends('admin.layouts.admin')

@section('admin_content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">CJ Sync Logs</h1>
            <p class="text-sm text-gray-500">API request history and error logs.</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex gap-3">
        <select name="type" class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-red-200">
            <option value="">All Types</option>
            <option value="product_import" {{ request('type') === 'product_import' ? 'selected' : '' }}>Product Import</option>
            <option value="stock_sync" {{ request('type') === 'stock_sync' ? 'selected' : '' }}>Stock Sync</option>
            <option value="order_submit" {{ request('type') === 'order_submit' ? 'selected' : '' }}>Order Submit</option>
            <option value="order_sync" {{ request('type') === 'order_sync' ? 'selected' : '' }}>Order Sync</option>
            <option value="image_download" {{ request('type') === 'image_download' ? 'selected' : '' }}>Image Download</option>
        </select>
        <select name="status" class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-red-200">
            <option value="">All Status</option>
            <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Success</option>
            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-bold text-white" style="background:#e8353b">Filter</button>
        <a href="{{ route('admin.cj.logs') }}" class="px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">Reset</a>
    </form>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-[11px] uppercase tracking-wider font-bold text-gray-500">
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Reference</th>
                        <th class="px-6 py-4">Message</th>
                        <th class="px-6 py-4">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 transition-all">
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600">{{ str_replace('_', ' ', $log->type) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $log->status === 'success' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                                {{ $log->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-mono text-gray-500">{{ $log->reference ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $log->message ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-400">{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-gray-400">No logs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-50">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
