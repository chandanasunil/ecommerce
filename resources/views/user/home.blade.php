<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Products</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            background: #f4f7f9;
            color: #333;
        }

        header {
            background-color: #1e3a8a;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
        }

        .logout-button {
            padding: 8px 15px;
            background-color: #ef4444;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }

        .logout-button:hover {
            background-color: #b91c1c;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        h2 {
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .filter {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
        }

        .filter input[type="number"] {
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 120px;
        }

        .filter label {
            display: flex;
            align-items: center;
            font-weight: 600;
        }

        .filter button {
            padding: 8px 15px;
            border: none;
            background-color: #2563eb;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .filter button:hover {
            background-color: #1e3a8a;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card h3 {
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        .product-card p {
            flex-grow: 1;
            margin-bottom: 10px;
        }

        .product-card strong {
            display: block;
            margin-bottom: 8px;
        }

        .product-card form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .product-card input[type="number"] {
            width: 60px;
            padding: 6px 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .product-card button {
            padding: 6px 12px;
            border: none;
            background-color: #2563eb;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .product-card button:hover {
            background-color: #1e3a8a;
        }

        .cart-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        .cart-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .filter {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter input, .filter button {
                width: 100%;
            }

            .product-card form {
                flex-direction: column;
                align-items: flex-start;
            }

            .product-card input[type="number"] {
                width: 100%;
            }

            .product-card button {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Product List</h1>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </header>

    <div class="container">

        <a href="{{ route('cart.index') }}" class="cart-link">View Cart</a>

        <!-- Filter Section -->
        <form method="GET" action="/home" class="filter">
            <input type="number" name="min_price" placeholder="Min Price" value="{{ request('min_price') }}">
            <input type="number" name="max_price" placeholder="Max Price" value="{{ request('max_price') }}">

            <label>
                <input type="checkbox" name="available" value="1" 
                       {{ request('available') == '1' ? 'checked' : '' }}>
                In Stock Only
            </label>

            <button type="submit">Filter</button>
        </form>

        <!-- Product List -->
        <div class="products">
            @foreach($products as $product)
                <div class="product-card">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                    <strong>Price: ₹{{ $product->price }}</strong>
                    <strong>Stock: {{ $product->stock }}</strong>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                        <button type="submit">Add to Cart</button>
                    </form>
                </div>
            @endforeach
        </div>

    </div>

</body>
</html>
