<h2>Your Orders</h2>

@foreach($orders as $order)
<div>
    <h3>Order #{{ $order->id }} — ₹{{ $order->total_price }}</h3>
    <p>Date: {{ $order->created_at }}</p>

    <ul>
        @foreach($order->items as $i)
            <li>
                {{ $i->product->name }} x {{ $i->quantity }} — ₹{{ $i->price }}
            </li>
        @endforeach
    </ul>

</div>
<hr>
@endforeach
