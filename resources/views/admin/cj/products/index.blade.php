@extends('admin.layouts.admin')

@section('admin_content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">CJ Products</h1>
            <p class="text-sm text-gray-500">Manage imported CJ Dropshipping products.</p>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.cj.products.sync-stock') }}" method="POST">
                @csrf
                <button class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-all">
                    <i class="fas fa-sync-alt"></i> Sync Stock
                </button>
            </form>
            <a href="{{ route('admin.cj.products.search') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white transition-all shadow-lg shadow-primary/20" style="background:#e8353b">
                <i class="fas fa-search"></i> Search & Import
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-xs text-gray-400 uppercase tracking-wider font-bold">Total Imported</p>
            <p class="text-3xl font-black text-gray-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-xs text-gray-400 uppercase tracking-wider font-bold">Published</p>
            <p class="text-3xl font-black text-green-600 mt-1">{{ $stats['published'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-xs text-gray-400 uppercase tracking-wider font-bold">Out of Stock</p>
            <p class="text-3xl font-black text-red-500 mt-1">{{ $stats['inactive'] }}</p>
        </div>
    </div>

    {{-- Bulk Action Bar (hidden by default) --}}
    <div id="bulkBar" class="hidden items-center justify-between bg-red-50 border border-red-100 rounded-2xl px-5 py-3">
        <p class="text-sm font-bold text-red-700">
            <span id="selectedCount">0</span> product(s) selected
        </p>
        <div class="flex items-center gap-3">
            <button onclick="bulkPublish()" class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-bold hover:bg-green-700 transition-all">
                <i class="fas fa-upload"></i> Publish Selected
            </button>
            <button onclick="bulkDelete()" class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-bold hover:bg-red-700 transition-all">
                <i class="fas fa-trash"></i> Delete Selected
            </button>
        </div>
    </div>

    {{-- Bulk Delete Form (hidden) --}}
    <form id="bulkDeleteForm" action="{{ route('admin.cj.products.bulk-delete') }}" method="POST" class="hidden">
        @csrf
        <div id="bulkIdsContainer"></div>
    </form>

    {{-- Bulk Publish Form (hidden) --}}
    <form id="bulkPublishForm" action="{{ route('admin.cj.products.bulk-publish') }}" method="POST" class="hidden">
        @csrf
        <div id="bulkPublishIdsContainer"></div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-[11px] uppercase tracking-wider font-bold text-gray-500">
                        <th class="px-6 py-4 w-10">
                            <input type="checkbox" id="selectAll"
                                class="w-4 h-4 rounded accent-red-500 cursor-pointer"
                                title="Select All">
                        </th>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">CJ Cost</th>
                        <th class="px-6 py-4">Sell Price</th>
                        <th class="px-6 py-4">Profit</th>
                        <th class="px-6 py-4">Stock</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($products as $p)
                    <tr class="hover:bg-gray-50 transition-all group" id="row-{{ $p->id }}">
                        <td class="px-6 py-4">
                            <input type="checkbox" name="ids[]" value="{{ $p->id }}"
                                class="row-checkbox w-4 h-4 rounded accent-red-500 cursor-pointer"
                                onchange="updateBulkBar()">
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($p->main_image)
                                <img src="{{ str_starts_with($p->main_image, 'http') ? $p->main_image : asset('assets/images/cj-products/' . $p->main_image) }}"
                                     class="w-12 h-12 rounded-lg object-cover border border-gray-100"
                                     onerror="this.style.display='none'">
                                @else
                                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-300">
                                    <i class="fas fa-image"></i>
                                </div>
                                @endif
                                <div>
                                    <p class="text-sm font-bold text-gray-900 group-hover:text-primary transition-all line-clamp-1">{{ $p->name }}</p>
                                    <p class="text-[11px] text-gray-400">CJ: {{ $p->cj_pid }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">${{ $p->cj_price }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">₹{{ number_format($p->sell_price) }}</td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-green-600">₹{{ number_format($p->profit) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm {{ $p->stock < 5 ? 'text-red-500 font-bold' : 'text-gray-600' }}">{{ $p->stock }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($p->is_published)
                                <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-green-50 text-green-600">Published</span>
                            @elseif(!$p->is_active)
                                <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-500">Inactive</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-yellow-50 text-yellow-600">Draft</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.cj.products.show', $p) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-blue-50 hover:text-blue-500 transition-all text-xs">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!$p->is_published)
                                <form action="{{ route('admin.cj.products.publish', $p) }}" method="POST">
                                    @csrf
                                    <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-green-50 hover:text-green-500 transition-all text-xs" title="Publish">
                                        <i class="fas fa-upload"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.cj.products.destroy', $p) }}" method="POST" onsubmit="return confirm('Remove this product?')">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-red-50 hover:text-red-500 transition-all text-xs">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-16 text-center">
                            <i class="fas fa-cloud-download-alt text-4xl text-gray-200 mb-3 block"></i>
                            <p class="text-gray-400 font-medium">No products imported yet.</p>
                            <a href="{{ route('admin.cj.products.search') }}" class="mt-3 inline-block text-sm font-bold" style="color:#e8353b">Search & Import Products →</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-50">{{ $products->links() }}</div>
    </div>
</div>

@push('scripts')
<script>
const selectAll = document.getElementById('selectAll');
const bulkBar   = document.getElementById('bulkBar');
const countEl   = document.getElementById('selectedCount');

// Select All toggle
selectAll.addEventListener('change', function () {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = this.checked);
    updateBulkBar();
});

function updateBulkBar() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    const total   = document.querySelectorAll('.row-checkbox');

    countEl.textContent = checked.length;

    if (checked.length > 0) {
        bulkBar.classList.remove('hidden');
        bulkBar.classList.add('flex');
    } else {
        bulkBar.classList.add('hidden');
        bulkBar.classList.remove('flex');
    }

    // Sync select-all state
    selectAll.indeterminate = checked.length > 0 && checked.length < total.length;
    selectAll.checked = checked.length === total.length && total.length > 0;
}

function bulkPublish() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    if (!checked.length) return;
    if (!confirm(`Publish ${checked.length} product(s) to the store?`)) return;
    const container = document.getElementById('bulkPublishIdsContainer');
    container.innerHTML = '';
    checked.forEach(cb => {
        const input = document.createElement('input');
        input.type = 'hidden'; input.name = 'ids[]'; input.value = cb.value;
        container.appendChild(input);
    });
    document.getElementById('bulkPublishForm').submit();
}

function bulkDelete() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    if (checked.length === 0) return;

    if (!confirm(`Delete ${checked.length} selected product(s)? This cannot be undone.`)) return;

    const container = document.getElementById('bulkIdsContainer');
    container.innerHTML = '';
    checked.forEach(cb => {
        const input = document.createElement('input');
        input.type  = 'hidden';
        input.name  = 'ids[]';
        input.value = cb.value;
        container.appendChild(input);
    });

    document.getElementById('bulkDeleteForm').submit();
}
</script>
@endpush
@endsection

