<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <section class="users-section">
                        <div class="users-header">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-add">
                                <i class="fas fa-plus"></i> Add Product
                            </a>
                        </div>

                        <div class="table-card">
                            @if ($products->count())
                                <table class="users-table">
                                    <thead>
                                        <tr>
                                            <th>Product Name</th>
                                            <th>Generic Name</th>
                                            <th>Selling Price</th>
                                            <th>Stock Status</th>
                                            <th>Expiry Date</th>
                                            <th style="text-align:right;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td>
                                                    <div class="user-cell">
                                                        <div>
                                                            <div class="user-name">
                                                                <a href="{{ route('admin.products.show', $product->id) }}">
                                                                    {{ $product->name ?? 'Unknown' }}
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $product->generic_name ?? '' }}</td>
                                                <td>{{ $product->selling_price ?? '' }}</td>
                                                <td>
                                                    <span class="badge {{ $product->stock_status === 'in_stock' ? 'badge-active' : 'badge-inactive' }}">
                                                        {{ $product->stock_status ?? 'in_stock' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    {{ $product->expiry ? $product->expiry->format('Y, M j') : '—' }}
                                                </td>
                                                @if (auth()->user()->role === 'admin')
                                                    <td>
                                                        <div class="actions-cell">
                                                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                                               class="icon-btn edit"
                                                               aria-label="Edit {{ $product->name }}"
                                                               title="Edit">
                                                                <i class="fas fa-pen"></i>
                                                            </a>

                                                            <button
                                                                type="button"
                                                                class="icon-btn delete"
                                                                aria-label="Delete {{ $product->name }}"
                                                                title="Delete"
                                                                onclick="openDeleteModal('{{ $product->id }}', '{{ addslashes($product->name) }}')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="p-4">
                                    {{ $products->links() }}
                                </div>
                            @else
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="fas fa-folder-open"></i></div>
                                    <p>No products found.</p>
                                </div>
                            @endif
                        </div>
                    </section>

                    <!-- Single shared delete modal (outside the loop) -->
                    <div class="modal-overlay" id="deleteModalOverlay">
                        <div class="modal modal-sm">
                            <div class="modal-header">
                                <h3>Confirm Delete</h3>
                                <button type="button" class="modal-close" onclick="closeModal('deleteModalOverlay')">✕</button>
                            </div>

                            <form id="deleteProductForm" action="" method="POST">
                                @csrf
                                @method('DELETE')

                                <div class="modal-body">
                                    <p class="delete-msg">
                                        Are you sure you want to delete <strong id="delete_product_name"></strong>?
                                        This action cannot be undone.
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn-cancel" onclick="closeModal('deleteModalOverlay')">Cancel</button>
                                    <button type="submit" class="btn-confirm-delete">Yes, Delete</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(id, name) {
            const form = document.getElementById('deleteProductForm');
            form.action = `/admin/products/${id}`;
            document.getElementById('delete_product_name').textContent = name;
            document.getElementById('deleteModalOverlay').classList.add('active');
        }

        function closeModal(overlayId) {
            document.getElementById(overlayId).classList.remove('active');
        }
    </script>
</x-app-layout>