<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $category->name }}
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
             <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

            <div class="users-header">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Categories
                </a>
            </div>
            

            <table class="users-table">
                <thead>
                        <tr>
                            <th>Description</th>
                        </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            
                <p class="text-gray-600 mt-2">{{ $category->description }}</p>
                <span class="badge {{ $category->status === 'active' ? 'badge-active' : 'badge-inactive' }} mt-4 inline-block">
                    {{ ucfirst($category->status) }}
                </span>
                        </td>
                    </tr>
                </tbody>
                <thead>
                        <tr>
                            <th>Products in this Category</th>
                        </tr>
                </thead>
                <tbody>
                    <td>
                @if ($category->products->count())
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($category->products as $product)
                            <li>{{ $product->name }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500 mt-2">No products yet.</p>
                @endif
                    </td>
                </tbody>
                
                
            </table>
        </div>
        </div>
        </div>
    </div>
</x-app-layout>