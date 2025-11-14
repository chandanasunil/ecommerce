<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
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

        .message {
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }

        .message.success {
            color: green;
        }

        .message.error {
            color: red;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: center;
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

        input[type="number"] {
            width: 60px;
            padding: 6px 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            text-align: center;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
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

        .update-btn {
            background-color: #2563eb;
            color: white;
        }

        .update-btn:hover {
            background-color: #1e3a8a;
        }

        .remove-btn {
            background-color: #ef4444;
            color: white;
        }

        .remove-btn:hover {
            background-color: #b91c1c;
        }

        .place-order-btn {
            padding: 12px 20px;
            background-color: #10b981;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            border: none;
        }

        .place-order-btn:hover {
            background-color: #059669;
        }

        @media (max-width: 600px) {
            table th, table td {
                padding: 8px;
                font-size: 0.9rem;
            }

            input[type="number"] {
                width: 50px;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Your Cart</h1>
    </header>

    <div class="container">
        <!-- Back to Products Button -->
        <a href="{{ route('home') }}" class="back-button">← Back to Products</a>

        @if(session('success'))
            <p class="message success">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p class="message error">{{ session('error') }}</p>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price (₹)</th>
                    <th>Qty</th>
                    <th>Subtotal (₹)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>₹{{ $item->product->price }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $item->id) }}">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1">
                                <button class="update-btn">Update</button>
                            </form>
                        </td>
                        <td>₹{{ $item->quantity * $item->product->price }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="remove-btn" onclick="return confirm('Remove this item from cart?')">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <form method="POST" action="{{ route('order.place') }}">
            @csrf
            <button type="submit" class="place-order-btn">Place Order</button>
        </form>

    </div>

</body>
</html>
