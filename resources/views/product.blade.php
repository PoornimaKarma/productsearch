<!DOCTYPE html>
<html>
<head>
    <title>Product Filter</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .product { border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; }
        .filter { margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>Product Filter</h2>

<form method="GET" action="{{ route('products.index') }}" class="filter">
    <input type="text" name="search" placeholder="Search product..." value="{{ request('search') }}">
    
    <select name="category">
        <option value="">-- All Categories --</option>
        @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                {{ $cat }}
            </option>
        @endforeach
    </select>

    <input type="number" name="min_price" placeholder="Min Price" value="{{ request('min_price') }}">
    <input type="number" name="max_price" placeholder="Max Price" value="{{ request('max_price') }}">
    
    <button type="submit">Submit</button>
</form>

<hr>

@if($products->count())
    @foreach($products as $product)
        <div class="product">
            <h4>{{ $product->name }}</h4>
            <p>Category: {{ $product->category }}</p>
            <p>Price: ₹{{ $product->price }}</p>
        </div>
    @endforeach
@else
    <p>No products found.</p>
@endif

</body>
</html>
