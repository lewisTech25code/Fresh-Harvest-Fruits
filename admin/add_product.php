<?php include __DIR__ . '/../includes/header.php'; ?>
<main>
    <section class="container">
        <div class="section-title">
            <span>Admin</span>
            <h2>Add New Product</h2>
        </div>
        <div class="card card-vertical">
            <form class="form-field" action="#" method="post" enctype="multipart/form-data">
                <label for="title">Product Name</label>
                <input type="text" id="title" name="title" placeholder="Product name">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" placeholder="Fruit, juice, etc.">
                <label for="price">Price</label>
                <input type="text" id="price" name="price" placeholder="$0.00">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" placeholder="Quantity in stock">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5" placeholder="Product description"></textarea>
                <button class="btn" type="submit">Add Product</button>
            </form>
        </div>
    </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
