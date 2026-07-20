<?php
include "includes/header.php";
include "includes/navbar.php";
?>
<main>
    <section>
        <div class="container section-title">
            <span>Gallery</span>
            <h2>Scenes from our farm, factory, and delivery operations</h2>
        </div>
        <div class="grid grid-3">
            <div class="card card-vertical">
                <div class="card-media"><img src="uploads/farm.jpg" alt="Farm"></div>
                <div class="card-body">
                    <h3>Local Farms</h3>
                    <p>Our produce starts with trusted farms and careful harvest practices.</p>
                </div>
            </div>
            <div class="card card-vertical">
                <div class="card-media"><img src="uploads/factory.jpg" alt="Factory"></div>
                <div class="card-body">
                    <h3>Production</h3>
                    <p>Quality control and juice extraction happen daily in our clean facility.</p>
                </div>
            </div>
            <div class="card card-vertical">
                <div class="card-media"><img src="uploads/delivery.png" alt="Delivery"></div>
                <div class="card-body">
                    <h3>Delivery</h3>
                    <p>Fresh orders travel quickly from our hub to your home or business.</p>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include "includes/footer.php"; ?>
