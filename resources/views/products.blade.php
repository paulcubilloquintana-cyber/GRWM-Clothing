<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRWM Clothing | Products</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f5;
            color: #222;
        }

        header {
            background: #111;
            color: white;
            padding: 22px;
            text-align: center;
        }

        nav {
            background: #333;
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
        }

        h2 {
            text-align: center;
            margin: 35px 0;
        }

        .products {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
            padding: 20px;
        }

        .product {
            background: white;
            width: 280px;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px #ddd;
        }

        .product img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product h3 {
            margin: 15px 0 8px;
        }

        .product p {
            margin-bottom: 15px;
        }

        button {
            background: #111;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background: #555;
        }
    </style>
</head>

<body>

<header>
    <h1>GRWM CLOTHING</h1>
    <p>Get Ready With Me</p>
</header>

<nav>
    <a href="/">Home</a>
    <a href="/products">Products</a>
    <a href="/cart">My Cart</a>
</nav>

<h2>OUR PRODUCTS</h2>

<div class="products">

    <div class="product">
        <img src="{{ asset('images/oversized-shirt.png') }}" alt="Oversized Shirt">
        <h3>Oversized Shirt</h3>
        <p>₱450.00</p>

        <form action="{{ route('cart.add', 1) }}" method="POST">
            @csrf
            <button type="submit">ADD TO CART</button>
        </form>
    </div>

    <div class="product">
        <img src="{{ asset('images/classic-hoodie.png') }}" alt="Classic Hoodie">
        <h3>Classic Hoodie</h3>
        <p>₱850.00</p>

        <form action="{{ route('cart.add', 2) }}" method="POST">
            @csrf
            <button type="submit">ADD TO CART</button>
        </form>
    </div>

    <div class="product">
        <img src="{{ asset('images/cargo-pants.png') }}" alt="Cargo Pants">
        <h3>Cargo Pants</h3>
        <p>₱750.00</p>

        <form action="{{ route('cart.add', 3) }}" method="POST">
            @csrf
            <button type="submit">ADD TO CART</button>
        </form>
    </div>

</div>

</body>
</html>