    <section class="page-heading">
        <h1>Available Vehicles</h1>
        <p>Find your suitable vehicle from our collection.</p>

        <div class="search-box">
            <input type="text" id="vehicleSearch" placeholder="Type vehicle name or brand">
        </div>
    </section>

    <section class="vehicle-list" id="vehicleResults">
        <?php foreach ($vehicles as $v): ?>
            <div class="vehicle-box">
                <img src="<?php echo e($v["image"]); ?>" alt="<?php echo e($v["name"]); ?>">
                <h3><?php echo e($v["name"]); ?></h3>
                <p>Model: <?php echo e($v["model"]); ?></p>
                <p>Price: ৳ <?php echo number_format($v["price"]); ?></p>
                <a href="<?php echo url("main","vehicle","details","&id=".$v["id"]); ?>" class="primary-btn">View Details</a>
            </div>
        <?php endforeach; ?>
    </section>
