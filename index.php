<?php
$produk = [
    ["id" => 1, "name" => "Vas Bunga Serine", "category" => "Vas", "price"=> 130000, "desc"=>"Vas bergaya vintage dengan siluet lembut dan elegan.", "img"=>"vas1.jpg"],
    ["id" => 2, "name" => "Vas Bunga Blush Harmony", "category" => "Vas", "price"=> 135000, "desc"=>"Vas keramik cocok untuk bunga kering.", "img"=>"vas2.jpg"],
    ["id" => 3, "name" => "Vas Bunga Lune", "category" => "Vas", "price"=> 140000, "desc"=>"Vas bergaya vintage dengan nuansa rustic natural.", "img"=>"vas3.jpg"],

    ["id" => 4, "name" => "Cermin Solace", "category" => "Cermin", "price"=> 80000, "desc"=>"Cermin bundar dengan bingkai natural, tampilan calm & warm.", "img"=>"cermin1.jpg"],
    ["id" => 5, "name" => "Cermin Vintage Amour", "category" => "Cermin", "price"=> 75000, "desc"=>"Cermin bundar dengan bingkai vintage, tampilan unik.", "img"=>"cermin2.jpg"],
    ["id" => 6, "name" => "Cermin Aurora", "category" => "Cermin", "price"=> 60000, "desc"=>"Cermin bundar dengan bingkai nuansa kerajaan yang lembut.", "img"=>"cermin3.jpg"],

    ["id"=> 7, "name"=>"Piring Keramik Ivory Dew", "category"=>"Piring", "price"=>25000, "desc"=>"Piring ivory bertekstur halus untuk suasana meja yang hangat.", "img"=>"piring1.jpg"],
    ["id"=> 8, "name"=>"Piring Rustic Bloom", "category"=>"Piring", "price"=>35000, "desc"=>"Piring dengan aura alami dan lembut.", "img"=>"piring2.jpg"],
    ["id"=> 9, "name"=>"Piring Blossom Charm", "category"=>"Piring", "price"=>40000, "desc"=>"Piring dengan motif bunga pastel yang menenangkan.", "img"=>"piring3.jpg"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alica's Corner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">Alica's Corner!</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navmenu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="#" class="nav-link">Home</a></li>
            <li class="nav-item"><a href="#produk-container" class="nav-link">Produk</a></li>
            <li class="nav-item"><a href="#cart" class="nav-link">Keranjang</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <section class="text-center mt-5">
        <h1>Hi! Welcome to Alica's Corner</h1>
        <p class="text-muted">Furniture rumah bernuansa vintage</p>

        <div class="my-4">
            <button class="btn btn-outline-dark filter-btn" data-category="all">Lihat Semua</button>
            <button class="btn btn-outline-dark filter-btn" data-category="Vas">Vas</button>
            <button class="btn btn-outline-dark filter-btn" data-category="Cermin">Cermin</button>
            <button class="btn btn-outline-dark filter-btn" data-category="Piring">Piring</button>
        </div>
    </section>

    <div class="container mt-4">
        <div class="row g-4" id="produk-container">
            <?php foreach ($produk as $p): ?>
                <div class="col-12 col-md-4 produk-item" data-category="<?= $p['category']; ?>">
                    <div class="card p-3 shadow-sm text-center">
                        <img src="img/<?= $p["img"]; ?>" class="card-img-top rounded mb-3" alt="<?= $p["name"]; ?>">
                        <h4><?= $p["name"]; ?></h4>
                        <p class="text-muted mb-1"><?= $p["category"]; ?> • Rp <?= number_format($p["price"], 0, ',', '.'); ?></p>
                        <p><?= $p["desc"]; ?></p>
                        <button class="btn btn-outline-secondary add-cart" 
                                data-name="<?= $p["name"]; ?>" 
                                data-price="<?= $p["price"]; ?>">Tambah ke Keranjang</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <hr class="my-4">
        <div id="cart">
            <h4>Keranjang Belanja</h4>
            <ul id="cart-items" class="list-group mb-3"></ul>
            <div class="text-end">
                <strong>Total: <span id="cart-total">Rp 0</span></strong>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-5">
      <p class="mb-0">© <?= date("Y"); ?> Alica's Corner | Creating Vintage Stuff With Love</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>
</body>
</html>