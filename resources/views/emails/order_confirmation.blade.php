@component('mail::message')
# Order Confirmation

Hello {{ $order->user->name }},

Thank you for your purchase! Your order has been placed successfully.

## Order Details:
@foreach ($order->items as $item)
- **{{ $item->product->name }}**  
  Quantity: {{ $item->quantity }}  
  Price: ₹{{ $item->price }}
@endforeach

### Total: ₹{{ $order->total_price }}

We will notify you once the order is shipped.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
