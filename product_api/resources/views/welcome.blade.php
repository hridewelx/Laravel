<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog API</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Inter:wght@400;600;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #2d3436;
        }

        .hero {
            background: linear-gradient(135deg, #0984e3, #6c5ce7);
            color: white;
            padding: 80px 0;
            margin-bottom: 40px;
        }

        .code-block {
            background: #2d3436;
            color: #dfe6e9;
            padding: 15px;
            border-radius: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.9rem;
            position: relative;
        }

        .method {
            font-weight: 800;
            width: 80px;
            display: inline-block;
        }

        .badge-get {
            background-color: #0984e3;
        }

        .badge-post {
            background-color: #00b894;
        }

        .badge-put {
            background-color: #fdcb6e;
            color: #2d3436;
        }

        .badge-delete {
            background-color: #d63031;
        }

        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid #f1f2f6;
            font-weight: 600;
            padding: 15px 20px;
        }

        .param-table th {
            width: 150px;
        }
    </style>
</head>

<body>

    <div class="hero text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3"><i class="fas fa-cube me-3"></i>Product Catalog API</h1>
            <p class="lead opacity-75">A professional RESTful API for managing product inventory.</p>
            <div class="mt-4">
                <span class="badge bg-white text-primary px-3 py-2 rounded-pill me-2"><i
                        class="fas fa-check-circle me-1"></i> JSON Response</span>
                <span class="badge bg-white text-primary px-3 py-2 rounded-pill"><i class="fas fa-server me-1"></i> REST
                    Standard</span>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h4 class="mb-4 fw-bold text-secondary text-uppercase ls-1">Endpoints</h4>

                <!-- GET /api/products -->
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <span class="badge badge-get me-3 p-2">GET</span>
                        <code class="text-dark fs-5">/api/products</code>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Retrieve a list of all products.</p>
                        <div class="code-block">
                            curl -X GET http://127.0.0.1:8000/api/products
                        </div>
                    </div>
                </div>

                <!-- POST /api/products -->
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <span class="badge badge-post me-3 p-2">POST</span>
                        <code class="text-dark fs-5">/api/products</code>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Create a new product record.</p>
                        <table class="table table-bordered param-table mb-3">
                            <thead class="table-light">
                                <tr>
                                    <th>Parameter</th>
                                    <th>Type</th>
                                    <th>Required</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>name</td>
                                    <td>string</td>
                                    <td>Yes</td>
                                </tr>
                                <tr>
                                    <td>price</td>
                                    <td>decimal</td>
                                    <td>Yes</td>
                                </tr>
                                <tr>
                                    <td>stock</td>
                                    <td>integer</td>
                                    <td>Yes</td>
                                </tr>
                                <tr>
                                    <td>description</td>
                                    <td>string</td>
                                    <td>No</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="code-block">
                            curl -X POST http://127.0.0.1:8000/api/products \
                            -H "Content-Type: application/json" \
                            -d '{"name": "Laptop", "price": 999.99, "stock": 10}'
                        </div>
                    </div>
                </div>

                <!-- GET /api/products/{id} -->
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <span class="badge badge-get me-3 p-2">GET</span>
                        <code class="text-dark fs-5">/api/products/{id}</code>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Retrieve details of a specific product.</p>
                    </div>
                </div>

                <!-- PUT /api/products/{id} -->
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <span class="badge badge-put me-3 p-2">PUT</span>
                        <code class="text-dark fs-5">/api/products/{id}</code>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Update an existing product.</p>
                        <div class="code-block">
                            curl -X PUT http://127.0.0.1:8000/api/products/1 \
                            -H "Content-Type: application/json" \
                            -d '{"price": 899.99}'
                        </div>
                    </div>
                </div>

                <!-- DELETE /api/products/{id} -->
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <span class="badge badge-delete me-3 p-2">DELETE</span>
                        <code class="text-dark fs-5">/api/products/{id}</code>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Remove a product from inventory.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer class="text-center py-4 text-muted small">
        &copy; {{ date('Y') }} Product Catalog API. Built with Laravel.
    </footer>

</body>

</html>