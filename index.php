
<?php
session_start();

$products = [
    1 => ['name' => 'Laptop', 'price' => 5500000, 'image' => 'laptop.jpeg'],
    2 => ['name' => 'Mouse', 'price' => 150000, 'image' => 'mouse.jpeg'],
    3 => ['name' => 'Keyboard', 'price' => 300000, 'image' => 'key.jpeg'],
    4 => ['name' => 'Headset', 'price' => 250000, 'image' => 'head.jpeg'],
    5 => ['name' => 'Anti Gores', 'price' => 25000, 'image' => 'anti.jpeg'],
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    $qty = isset($_GET['qty']) ? max(1, (int)$_GET['qty']) : 1;

    if (isset($products[$id])) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
    }

    header('Location: index.php');
    exit();
}

if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);

    header('Location: index.php');
    exit();
}

$total = 0;
foreach ($_SESSION['cart'] as $id => $qty) {
    $total += $products[$id]['price'] * $qty;
}

$paymentSuccess = false;
$paid = 0;
$change = 0;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay'])) {
    $paid = (int)$_POST['amount_paid'];

    if ($paid >= $total) {
        $change = $paid - $total;
        $paymentSuccess = true;

        $_SESSION['receipt'] = [
            'cart' => $_SESSION['cart'],
            'total' => $total,
            'paid' => $paid,
            'change' => $change,
            'date' => date('d-m-Y H:i:s')
        ];

        $_SESSION['cart'] = [];
    } else {
        $error = "Uang pembayaran kurang!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bounty Store</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: white;
            padding: 20px;
            min-height: 100vh;
        }

        .marquee {
            overflow: hidden;
            white-space: nowrap;
            background: rgba(255,255,255,0.15);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: yellow;
            font-size: 24px;
            font-weight: bold;
        }

        .marquee span {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 12s linear infinite;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .box {
            flex: 1;
            min-width: 350px;
            background: rgba(255,255,255,0.12);
            padding: 20px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            margin-top: 10px;
            background: rgba(255,255,255,0.08);
        }

        th, td {
            padding: 12px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        th {
            background: rgba(255,255,255,0.15);
        }

        input[type=number] {
            padding: 6px;
            width: 70px;
            border-radius: 5px;
            border: none;
        }

        .payment-input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        .button {
            display: inline-block;
            padding: 8px 14px;
            background: #00c853;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 5px;
        }

        .remove {
            background: red;
        }

        .button:hover {
            opacity: 0.85;
        }

        .product-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid white;
        }

        .receipt-img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 5px;
            vertical-align: middle;
        }

        .receipt {
            background: white;
            color: black;
            max-width: 380px;
            margin: 30px auto;
            padding: 20px;
            font-family: monospace;
            border: 2px dashed black;
            border-radius: 10px;
        }

        .receipt h3,
        .receipt p {
            margin-bottom: 5px;
        }

        .receipt hr {
            margin: 10px 0;
        }

        footer {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            .receipt, .receipt * {
                visibility: visible;
            }

            .receipt {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="marquee">
    <span>Selamat datang di Store Bounty • Produk Berkualitas • Harga Terjangkau • Belanja Aman & Nyaman</span>
</div>

<h1>Bounty Store</h1>

<div class="container">

    <div class="box">
        <h2>Daftar Produk</h2>

        <table>
            <tr>
                <th>Foto</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>

            <?php foreach ($products as $id => $product): ?>
            <tr>
                <td><img src="<?php echo $product['image']; ?>" class="product-img"></td>
                <td><?php echo $product['name']; ?></td>
                <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                <td>
                    <form method="GET" action="index.php">
                        <input type="hidden" name="add" value="<?php echo $id; ?>">
                        <input type="number" name="qty" value="1" min="1">
                </td>
                <td>
                        <button type="submit" class="button">Tambah</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="box">
        <h2>Keranjang Belanja</h2>

        <?php if (!empty($_SESSION['cart'])): ?>

        <table>
            <tr>
                <th>Foto</th>
                <th>Produk</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>

            <?php foreach ($_SESSION['cart'] as $id => $qty):
                $subtotal = $products[$id]['price'] * $qty;
            ?>
            <tr>
                <td><img src="<?php echo $products[$id]['image']; ?>" class="product-img"></td>
                <td><?php echo $products[$id]['name']; ?></td>
                <td><?php echo $qty; ?></td>
                <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                <td>
                    <a class="button remove" href="index.php?remove=<?php echo $id; ?>">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h3 style="margin-top:15px;">
            Total: Rp <?php echo number_format($total, 0, ',', '.'); ?>
        </h3>

        <form method="POST">
            <label>Masukkan Jumlah Pembayaran:</label>
            <input type="number" name="amount_paid" class="payment-input" required>
            <button type="submit" name="pay" class="button">Bayar Sekarang</button>
        </form>

        <?php if ($error): ?>
            <p style="color: yellow; margin-top: 10px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php else: ?>
            <p>Keranjang masih kosong.</p>
        <?php endif; ?>
    </div>

</div>

<?php if ($paymentSuccess && isset($_SESSION['receipt'])):
    $receipt = $_SESSION['receipt'];
?>
<div class="receipt">
    <center>
        <h3>TOKO DALAM NEGERI</h3>
        <p>Jl. Belanja Hemat No.1</p>
        <p><?php echo $receipt['date']; ?></p>
    </center>

    <hr>

    <?php foreach ($receipt['cart'] as $id => $qty):
        $subtotal = $products[$id]['price'] * $qty;
    ?>
        <p><img src="<?php echo $products[$id]['image']; ?>" class="receipt-img"><?php echo $products[$id]['name']; ?></p>
        <p>
            <?php echo $qty; ?> x Rp <?php echo number_format($products[$id]['price'], 0, ',', '.'); ?>
            <span style="float:right;">
                Rp <?php echo number_format($subtotal, 0, ',', '.'); ?>
            </span>
        </p>
    <?php endforeach; ?>

    <hr>

    <p>Total <span style="float:right;">Rp <?php echo number_format($receipt['total'], 0, ',', '.'); ?></span></p>
    <p>Bayar <span style="float:right;">Rp <?php echo number_format($receipt['paid'], 0, ',', '.'); ?></span></p>
    <p>Kembali <span style="float:right;">Rp <?php echo number_format($receipt['change'], 0, ',', '.'); ?></span></p>

    <hr>

    <center>
        <p>*** TERIMA KASIH ***</p>
        <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
        <button class="button" onclick="window.print()">Cetak Struk</button>
    </center>
</div>

<?php unset($_SESSION['receipt']); endif; ?>

<footer>
    © <?php echo date('Y'); ?> Toko DALAM NEGERI | Belanja Mudah dan Cepat
</footer>

</body>
</html>
```

