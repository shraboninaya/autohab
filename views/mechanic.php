    <section class="dashboard-heading">
        <h1>Mechanic Dashboard</h1>
        <p>Manage your vehicle service requests.</p>
    </section>

    <section class="profile-section">
        <div class="profile-box">
            <h2>Mechanic Profile</h2>
            <p><strong>Name:</strong> <?php echo e($me["full_name"]); ?></p>
            <p><strong>Email:</strong> <?php echo e($me["email"]); ?></p>
            <p><strong>Phone:</strong> <?php echo e($me["phone"]); ?></p>
            <p><strong>User Type:</strong> Mechanic</p>
        </div>
    </section>

    <section class="mechanic-section">
        <h2>Service Requests</h2>
        <div class="service-table-container">
            <table class="service-table">
                <thead>
                    <tr><th>Customer Name</th><th>Vehicle</th><th>Service Type</th><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if (count($requests) == 0): ?>
                        <tr><td colspan="5">No service requests yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($requests as $r): ?>
                        <tr>
                            <td><?php echo e($r["full_name"]); ?></td>
                            <td><?php echo e($r["vehicle_name"]); ?></td>
                            <td><?php echo e($r["service_type"]); ?></td>
                            <td><?php echo e($r["service_date"]); ?></td>
                            <td>
                                <form method="post" action="<?php echo url("main","mechanic","updateStatus"); ?>">
                                    <input type="hidden" name="id" value="<?php echo $r["id"]; ?>">
                                    <select name="status" class="service-status">
                                        <?php foreach (ServiceRequest::$statuses as $s): ?>
                                            <option value="<?php echo e($s); ?>" <?php if ($r["status"] == $s) echo "selected"; ?>><?php echo e($s); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="primary-btn small-btn">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
