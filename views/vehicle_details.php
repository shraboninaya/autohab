    <section class="details-container">
        <div class="details-image">
            <img src="<?php echo e($vehicle["image"]); ?>" alt="<?php echo e($vehicle["name"]); ?>">
        </div>

        <div class="details-info">
            <h1><?php echo e($vehicle["name"]); ?></h1>
            <h2>Price: ৳ <?php echo number_format($vehicle["price"]); ?></h2>

            <p><strong>Model:</strong> <?php echo e($vehicle["model"]); ?></p>
            <p><strong>Brand:</strong> <?php echo e($vehicle["brand"]); ?></p>

            <a href="<?php echo url("main","vehicle"); ?>" class="primary-btn">Back to Vehicles</a>
        </div>
    </section>
