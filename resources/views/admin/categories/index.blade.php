<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Categories') }}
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
                            <a href="{{ route('admin.categories.create') }}" class="btn btn-add">
                                <i class="fas fa-plus"></i> Add Category
                            </a>
                        </div>

                        <div class="table-card">
                            @if ($categories->count())
                                <table class="users-table">
                                    <thead>
                                        <tr>
                                            <th>Category Name</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Created</th>
                                            <th style="text-align:right;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($categories as $category)
                                            <tr>
                                                <td>
                                                    <div class="user-cell">
                                                        <div>
                                                            <div class="user-name">
                                                                <a href="{{ route('admin.categories.show', $category->id) }}">
                                                                    {{ $category->name ?? 'Unknown' }}
                                                                </a>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $category->description ?? '' }}</td>
                                                <td>
                                                    <span class="badge {{ $category->status === 'active' ? '.badge-active' : 'badge-inactive' }}">
                                                        {{ $category->status ?? 'active' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    {{ $category->created_at ? $category->created_at->format('Y, M j') : '—' }}
                                                </td>
                                                @if (auth()->user()->role==='admin')
                                                <td>
                                                    <div class="actions-cell">
                                                        
                                                            {{-- href="{{ route('admin.categories.edit', $category->id) }}" --}}
                                                            <class="icon-btn edit"
                                                            aria-label="Edit {{ $category->name }}"
                                                            title="Edit">
                                                            <i class="fas fa-pen"></i>
                                                        </a>

                                                        <button
                                                            type="button"
                                                            class="icon-btn delete"
                                                            aria-label="Delete {{ $category->name }}"
                                                            title="Delete"
                                                            onclick="openDeleteModal('{{ $category->id }}', '{{ addslashes($category->name) }}')">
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
                                  {{ $categories->links() }}
                                </div>
                            @else
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="fas fa-folder-open"></i></div>
                                    <p>No categories found.</p>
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

                            <form id="deleteCategoryForm" action="" method="POST">
                                @csrf
                                @method('DELETE')

                                <div class="modal-body">
                                    <p class="delete-msg">
                                        Are you sure you want to delete <strong id="delete_category_name"></strong>?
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
            const form = document.getElementById('deleteCategoryForm');
            form.action = `/admin/categories/${id}`;
            document.getElementById('delete_category_name').textContent = name;
            document.getElementById('deleteModalOverlay').classList.add('active');
        }

        function closeModal(overlayId) {
            document.getElementById(overlayId).classList.remove('active');
        }
    </script>
</x-app-layout>