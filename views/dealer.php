    <section class="dashboard-heading">
        <h1>Dealer Dashboard</h1>
        <p>Manage your vehicle listings from here.</p>
    </section>

    <section class="profile-section">
        <div class="profile-box">
            <h2>Dealer Profile</h2>
            <p><strong>Name:</strong> <?php echo e($me["full_name"]); ?></p>
            <p><strong>Email:</strong> <?php echo e($me["email"]); ?></p>
            <p><strong>User Type:</strong> Automobile Dealer</p>
        </div>
    </section>

    <section class="dealer-section">
        <h2>Add New Vehicle</h2>
        <div class="dealer-form-box">
            <form method="post" action="<?php echo url("shop","dealer","add"); ?>">
                <label>Vehicle Name</label>
                <input type="text" name="name" placeholder="Enter vehicle name">

                <label>Brand</label>
                <input type="text" name="brand" placeholder="Enter brand name">

                <label>Model</label>
                <input type="text" name="model" placeholder="Enter model year">

                <label>Price</label>
                <input type="text" name="price" placeholder="Enter vehicle price">

                <label>Image Link (optional)</label>
                <input type="text" name="image" placeholder="https://...">

                <button type="submit" class="form-btn">Add Vehicle</button>
            </form>
        </div>
    </section>

    <section class="dealer-section">
        <h2>My Vehicle Listings</h2>
        <div class="dealer-table-container">
            <table class="dealer-table">
                <thead>
                    <tr><th>Vehicle Name</th><th>Brand</th><th>Model</th><th>Price</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if (count($vehicles) == 0): ?>
                        <tr><td colspan="5">No vehicles added yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($vehicles as $v): ?>
                        <tr>
                            <td><?php echo e($v["name"]); ?></td>
                            <td><?php echo e($v["brand"]); ?></td>
                            <td><?php echo e($v["model"]); ?></td>
                            <td><?php echo number_format($v["price"]); ?></td>
                            <td>
                                <form method="post" action="<?php echo url("shop","dealer","delete"); ?>" onsubmit="return confirm('Delete this vehicle?');">
                                    <input type="hidden" name="id" value="<?php echo $v["id"]; ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
