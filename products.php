<?php
include "includes/header.php";
include "includes/navbar.php";
?>
<main>
    <section>
        <div class="container section-title">
            <span>Products</span>
            <h2>Handpicked fresh fruit, juice packs, and specialty produce.</h2>
        </div>
        <div class="grid grid-3">
            <div class="card card-vertical">
                <h3>Fruit Boxes</h3>
                <p>Curated fruit crates designed for families, retailers, and corporate gifting.</p>
                <a class="btn btn-secondary" href="shop.php">View Fruit Boxes</a>
            </div>
            <div class="card card-vertical">
                <h3>Cold-Pressed Juices</h3>
                <p>Fresh juices made daily from premium fruits and natural ingredients.</p>
                <a class="btn btn-secondary" href="shop.php">Explore Juices</a>
            </div>
            <div class="card card-vertical">
                <h3>Seasonal Picks</h3>
                <p>Discover the best seasonal fruit selections and limited-run blends.</p>
                <a class="btn btn-secondary" href="shop.php">Shop Seasonal</a>
            </div>
        </div>
    </section>
    <section>
        <div class="container section-title">
            <span>Featured Categories</span>
            <h2>Fresh Harvest fruit collections for every need.</h2>
        </div>
        <div class="grid grid-4">
            <div class="card card-vertical">
                <div class="badge">Citrus</div>
                <p>Bright, juicy oranges and tangerines for snacking and juice.</p>
            </div>
            <div class="card card-vertical">
                <div class="badge">Berries</div>
                <p>Strawberries, blueberries and raspberries in fresh, premium quality.</p>
            </div>
            <div class="card card-vertical">
                <div class="badge">Tropical</div>
                <p>Mangoes, pineapples, and exotic fruits sourced from trusted farms.</p>
            </div>
            <div class="card card-vertical">
                <div class="badge">Greens</div>
                <p>Leafy produce and juice-ready green blends for wellness routines.</p>
            </div>
        </div>
    </section>
</main>
<?php include "includes/footer.php"; ?>