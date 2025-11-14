<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: #f4f7f9;
            color: #333;
        }

        header {
            background-color: #1e3a8a;
            color: white;
            padding: 20px 0;
            text-align: center;
        }

        .menu {
            background-color: #2563eb;
            padding: 10px 0;
            text-align: center;
        }

        .menu a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        .menu a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            flex: 1 1 220px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 1.5rem;
            font-weight: bold;
        }

        h2 {
            color: #1e3a8a;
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

        footer {
            text-align: center;
            padding: 15px;
            margin-top: 40px;
            color: #555;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stats {
                flex-direction: column;
            }

            .card {
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Welcome, Admin</h1>
    </header>

    <div class="menu">
        <a href="{{ route('products.index') }}">Manage Products</a>
        <a href="/logout"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           Logout
        </a>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

    <div class="container">
        <h2>Admin Dashboard</h2>

        <!-- Stats Cards -->
        <div class="stats">
            <div class="card">
                <h3>Total Orders</h3>
                <p>{{ $totalOrders }}</p>
            </div>
            <div class="card">
                <h3>Total Revenue</h3>
                <p>₹{{ $totalRevenue }}</p>
            </div>
            <div class="card">
                <h3>Total Products</h3>
                <p>{{ $totalProducts }}</p>
            </div>
            <div class="card">
                <h3>Total Users</h3>
                <p>{{ $totalUsers }}</p>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <h2>Recent Orders</h2>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>₹{{ $order->total_price }}</td>
                    <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

    <footer>
        &copy; {{ date('Y') }} Admin Dashboard. All rights reserved.
    </footer>

</body>
</html>
