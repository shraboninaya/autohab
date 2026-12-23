    <section class="dashboard-heading">
        <h1>Customer Dashboard</h1>
        <p>Welcome to your AutoHub account!</p>
    </section>

    <section class="profile-section">
        <div class="profile-box">
            <h2>My Profile</h2>
            <p><strong>Name:</strong> <?php echo e($me["full_name"]); ?></p>
            <p><strong>Email:</strong> <?php echo e($me["email"]); ?></p>
            <p><strong>Phone:</strong> <?php echo e($me["phone"]); ?></p>
            <p><strong>User Type:</strong> <?php echo e($me["role"]); ?></p>
        </div>
    </section>

    <section class="dealer-section">
        <h2>Book a Service</h2>
        <div class="dealer-form-box">
            <form method="post" action="<?php echo url("shop","customer","book"); ?>">
                <label>Vehicle</label>
                <select name="vehicle">
                    <option value="">-- Select vehicle --</option>
                    <?php foreach ($vehicles as $v): ?>
                        <option value="<?php echo e($v["name"]); ?>"><?php echo e($v["name"]); ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Service Type</label>
                <select name="service_type">
                    <option value="">-- Select service --</option>
                    <?php foreach (Booking::$types as $t): ?>
                        <option value="<?php echo e($t); ?>"><?php echo e($t); ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Date</label>
                <input type="date" name="service_date">

                <button type="submit" class="form-btn">Book Service</button>
            </form>
        </div>
    </section>

    <section class="dealer-section">
        <h2>My Bookings</h2>
        <div class="dealer-table-container">
            <table class="dealer-table">
                <thead>
                    <tr><th>Vehicle</th><th>Service Type</th><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if (count($bookings) == 0): ?>
                        <tr><td colspan="4">You have no bookings yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?php echo e($b["vehicle_name"]); ?></td>
                            <td><?php echo e($b["service_type"]); ?></td>
                            <td><?php echo e($b["service_date"]); ?></td>
                            <td><?php echo e($b["status"]); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
