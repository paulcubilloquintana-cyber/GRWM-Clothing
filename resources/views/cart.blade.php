<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GRWM Clothing - My Cart</title>

    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 700px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
        }

        button {
            background: black;
            color: white;
            padding: 12px 20px;
            border: none;
        }

        a {
            color: black;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>GRWM CLOTHING</h1>
    <h2>MY SHOPPING CART</h2>

    @if(count($cart) > 0)

        @php $total = 0; @endphp

        @foreach($cart as $item)

            <p>
                {{ $item['name'] }}
                - ₱{{ number_format($item['price'], 2) }}
                x {{ $item['quantity'] }}
            </p>

            @php
                $total += $item['price'] * $item['quantity'];
            @endphp

        @endforeach

        <hr>

        <h3>TOTAL: ₱{{ number_format($total, 2) }}</h3>

    @else

        <p>Your shopping cart is empty.</p>

    @endif

    <a href="/products">Continue Shopping</a>

</div>

</body>
</html>
