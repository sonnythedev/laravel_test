<!DOCTYPE html>
<html>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
<div class="container mt-5 crudContainer">
    <h3>Sonny's Product CRUD</h3>

    <form id="productForm" class="row mb-4 g-3">
        <input type="hidden" name="id" id="editId">
        <div class="col-md-3"><input type="text" name="name" id="name" class="form-control" placeholder="Product Name" required></div>
        <div class="col-md-2"><input type="number" name="quantity" id="qty" class="form-control" placeholder="Quantity" required></div>
        <div class="col-md-2"><input type="number" step="0.01" name="price" id="price" class="form-control" placeholder="Price" required></div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary">Save Product</button></div>
    </form>

    <table class="table table-bordered myTable">
        <thead><tr><th>Product Name</th><th>Quantity</th><th>Price</th><th>Date</th><th>Total</th><th>Edit</th></tr></thead>
        <tbody>
        @foreach($products as $p)
            <tr>
                <td>{{$p['name']}}</td><td>{{$p['quantity']}}</td><td>{{$p['price']}}</td>
                <td>{{$p['created_at']}}</td><td>{{number_format($p['total'], 2)}}</td>
                <td>
                    <button class="btn btn-sm btn-info" onclick="edit({{$p['id']}}, '{{$p['name']}}', {{$p['quantity']}}, {{$p['price']}})">Edit</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteProduct({{$p['id']}})">Delete</button>
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot><tr><td colspan="4" class="text-end"><strong>Sum Total</strong></td><td colspan="2"><strong>{{number_format($grandTotal, 2)}}</strong></td></tr></tfoot>
    </table>

</div>
<!-- The following 2 js file is for bootstrap styling and app.js -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
