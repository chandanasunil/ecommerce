<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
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
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 {
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .add-button {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background-color: #2563eb;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .add-button:hover {
            background-color: #1e3a8a;
        }

        .success-message {
            color: green;
            font-weight: 600;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
        }

        table th {
            background-color: #2563eb;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f0f4ff;
        }

        table tr:hover {
            background-color: #dbe5ff;
        }

        .action-buttons a, .action-buttons button {
            padding: 6px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }

        .action-buttons a {
            background-color: #2563eb;
            color: white;
        }

        .action-buttons a:hover {
            background-color: #1e3a8a;
        }

        .action-buttons button {
            background-color: #ef4444;
            color: white;
        }

        .action-buttons button:hover {
            background-color: #b91c1c;
        }

        @media (max-width: 600px) {
            table th, table td {
                padding: 8px 10px;
            }

            .action-buttons a, .action-buttons button {
                padding: 5px 8px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Products</h1>
    </header>

    <div class="container">

        <!-- Add Product Button -->
        <a href="{{ route('products.create') }}" class="add-button">+ Add Product</a>

        <!-- Success Message -->
        @if(session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif

        <!-- Products Table -->
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price (₹)</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->stock }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('products.edit', $product->id) }}">Edit</a>

                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete this product?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</body>
</html>
