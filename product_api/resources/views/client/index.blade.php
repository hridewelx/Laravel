@extends('client.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Product Inventory</h2>
        <a href="{{ route('client.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div id="loading" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <table class="table table-hover d-none" id="productTable">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productTableBody">
                    <!-- Javascript will populate this -->
                </tbody>
            </table>

            <div id="emptyState" class="text-center py-5 d-none">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">No products found.</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetchProducts();
        });

        function fetchProducts() {
            const loading = document.getElementById('loading');
            const table = document.getElementById('productTable');
            const emptyState = document.getElementById('emptyState');
            const tbody = document.getElementById('productTableBody');

            fetch(API_URL)
                .then(response => response.json())
                .then(data => {
                    loading.classList.add('d-none');
                    tbody.innerHTML = '';

                    if (data.length === 0) {
                        emptyState.classList.remove('d-none');
                        table.classList.add('d-none');
                        return;
                    }

                    table.classList.remove('d-none');
                    emptyState.classList.add('d-none');

                    data.forEach(product => {
                        const row = `
                                <tr>
                                    <td>#${product.id}</td>
                                    <td class="fw-bold">${product.name}</td>
                                    <td>$${product.price}</td>
                                    <td>
                                        <span class="badge ${product.stock > 0 ? 'bg-success' : 'bg-danger'}">
                                            ${product.stock > 0 ? product.stock + ' in stock' : 'Out of stock'}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="/products/${product.id}/edit" class="btn btn-sm btn-outline-primary me-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="deleteProduct(${product.id})" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                        tbody.innerHTML += row;
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    loading.innerHTML = '<p class="text-danger">Failed to load products.</p>';
                });
        }

        function deleteProduct(id) {
            if (!confirm('Are you sure you want to delete this product?')) return;

            fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
                .then(response => {
                    if (response.ok) {
                        fetchProducts(); // Reload list
                    } else {
                        alert('Failed to delete product');
                    }
                });
        }
    </script>
@endpush