    <section class="hero">
        <h1>Welcome to AutoHub</h1>
        <p>
            Buy, sell and manage automobiles easily with AutoHub.
            Explore different vehicles and services in one place.
        </p>
        <a href="<?php echo url("main","vehicle"); ?>" class="primary-btn">Explore Vehicles</a>
    </section>

    <section class="vehicles">
        <h2>Featured Vehicles</h2>
        <p>Explore some of our available vehicles.</p>

        <div class="vehicle-container">
            <?php foreach ($vehicles as $v): ?>
                <div class="vehicle-card">
                    <img src="<?php echo e($v["image"]); ?>" alt="<?php echo e($v["name"]); ?>">
                    <h3><?php echo e($v["name"]); ?></h3>
                    <p>Price: ৳ <?php echo number_format($v["price"]); ?></p>
                    <a href="<?php echo url("main","vehicle","details","&id=".$v["id"]); ?>" class="primary-btn">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="search-section">
        <h2>Search Your Vehicle</h2>
        <a href="<?php echo url("main","vehicle"); ?>" class="primary-btn">Search Vehicles</a>
    </section>

    <section class="services" id="services">
        <h2>Our Services</h2>
        <div class="service-container">
            <div class="service-card">
                <h3>Vehicle Sales</h3>
                <p>Find and explore different vehicles.</p>
            </div>
            <div class="service-card">
                <h3>Vehicle Service</h3>
                <p>Book maintenance and repair services.</p>
            </div>
            <div class="service-card">
                <h3>Easy Management</h3>
                <p>Manage automobile-related activities easily.</p>
            </div>
        </div>
    </section>

    <section class="about" id="about">
        <h2>About AutoHub</h2>
        <p>
            AutoHub is an Automobile Management System.
            It provides a platform for customers, dealers,
            mechanics and administrators to manage automobile
            related activities.
        </p>
    </section>
