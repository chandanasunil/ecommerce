<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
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
            text-align: center;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 {
            color: #1e3a8a;
            text-align: center;
            margin-bottom: 20px;
        }

        .back-button {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 15px;
            background-color: #2563eb;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-button:hover {
            background-color: #1e3a8a;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #1e3a8a;
        }

        .error-message {
            color: red;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }

        @media (max-width: 500px) {
            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Edit Product</h1>
    </header>

    <div class="container">

        <!-- Back to Products Button -->
        <a href="{{ route('products.index') }}" class="back-button">← Back to Products</a>

        <div class="form-card">
            @if($errors->any())
                <p class="error-message">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('products.update', $product->id) }}">
                @csrf
                @method('PUT')

                <label>Name</label>
                <input type="text" name="name" value="{{ $product->name }}" placeholder="Enter product name" required>

                <label>Description</label>
                <textarea name="description" placeholder="Enter product description">{{ $product->description }}</textarea>

                <label>Price</label>
                <input type="number" name="price" value="{{ $product->price }}" step="0.01" placeholder="Enter price" required>

                <label>Stock</label>
                <input type="number" name="stock" value="{{ $product->stock }}" placeholder="Enter stock quantity" required>

                <button type="submit">Update</button>
            </form>
        </div>
    </div>

</body>
</html>
