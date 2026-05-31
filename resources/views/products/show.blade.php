<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
<h1>{{ $product['name'] }}</h1>
<p>Price: ${{ $product['price'] }}</p>
<a href="/products">Back to List</a>
</body>
</html>
