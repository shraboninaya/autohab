    <section class="admin-section">
        <div class="dashboard-heading">
            <h1>Admin Dashboard</h1>
            <p>Welcome, <?php echo e($_SESSION["user"]["name"]); ?></p>
        </div>

        <div class="admin-stats">
            <div class="admin-stat-box"><h3>Total Users</h3><p><?php echo $totalUsers; ?></p></div>
            <div class="admin-stat-box"><h3>Total Vehicles</h3><p><?php echo $totalVehicles; ?></p></div>
            <div class="admin-stat-box"><h3>Service Requests</h3><p><?php echo $totalServices; ?></p></div>
        </div>

        <div class="admin-table-container">
            <h2>Manage Users</h2>
            <table class="admin-table">
                <thead>
                    <tr><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?php echo e($u["full_name"]); ?></td>
                            <td><?php echo e($u["email"]); ?></td>
                            <td><?php echo e($u["role"]); ?></td>
                            <td>
                                <?php if ($u["id"] != $_SESSION["user"]["id"]): ?>
                                    <form method="post" action="<?php echo url("main","admin","delete"); ?>" onsubmit="return confirm('Do you want to delete this item?');">
                                        <input type="hidden" name="type" value="user">
                                        <input type="hidden" name="id" value="<?php echo $u["id"]; ?>">
                                        <button type="submit" class="admin-delete-btn">Delete</button>
                                    </form>
                                <?php else: ?>
                                    (you)
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="admin-table-container">
            <h2>Vehicle Listings</h2>
            <table class="admin-table">
                <thead>
                    <tr><th>Vehicle Name</th><th>Brand</th><th>Price</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($vehicles as $v): ?>
                        <tr>
                            <td><?php echo e($v["name"]); ?></td>
                            <td><?php echo e($v["brand"]); ?></td>
                            <td><?php echo number_format($v["price"]); ?></td>
                            <td>
                                <form method="post" action="<?php echo url("main","admin","delete"); ?>" onsubmit="return confirm('Do you want to delete this item?');">
                                    <input type="hidden" name="type" value="vehicle">
                                    <input type="hidden" name="id" value="<?php echo $v["id"]; ?>">
                                    <button type="submit" class="admin-delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
