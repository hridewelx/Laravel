@extends('client.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Product</h2>
        <a href="{{ route('client.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <div id="loading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <form id="editProductForm" class="d-none">
                        <input type="hidden" id="productId" value="{{ $id }}">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price ($)</label>
                                <input type="number" step="0.01" class="form-control" id="price" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" class="form-control" id="stock" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="description" rows="3"></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const productId = document.getElementById('productId').value;
        const form = document.getElementById('editProductForm');
        const loading = document.getElementById('loading');

        // Load Product Data
        document.addEventListener('DOMContentLoaded', function () {
            fetch(`${API_URL}/${productId}`)
                .then(response => {
                    if (!response.ok) {
                        alert('Product not found');
                        window.location.href = "{{ route('client.index') }}";
                    }
                    return response.json();
                })
                .then(data => {
                    document.getElementById('name').value = data.name;
                    document.getElementById('price').value = data.price;
                    document.getElementById('stock').value = data.stock;
                    document.getElementById('description').value = data.description || '';

                    loading.classList.add('d-none');
                    form.classList.remove('d-none');
                })
                .catch(error => {
                    console.error('Error:', error);
                    loading.innerHTML = '<p class="text-danger">Failed to load product data.</p>';
                });
        });

        // Handle Update
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...';

            const data = {
                name: document.getElementById('name').value,
                price: document.getElementById('price').value,
                stock: document.getElementById('stock').value,
                description: document.getElementById('description').value
            };

            fetch(`${API_URL}/${productId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    alert('Product updated successfully!');
                    window.location.href = "{{ route('client.index') }}";
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating product.');
                    btn.disabled = false;
                    btn.innerText = 'Update Product';
                });
        });
    </script>
@endpush