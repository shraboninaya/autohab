    <section class="form-section">
        <div class="form-box">
            <h1>Create Account</h1>
            <p>Register to use AutoHub services.</p>

            <form id="registerForm" method="post" action="<?php echo url("main","auth","register"); ?>" novalidate>
                <label>Full Name</label>
                <input type="text" name="fullname" placeholder="Enter your full name" value="<?php echo e($old["fullname"]); ?>">
                <span class="error"><?php echo e($errors["fullname"] ?? ""); ?></span>

                <label>Email Address</label>
                <input type="text" name="email" placeholder="Enter your email" value="<?php echo e($old["email"]); ?>">
                <span class="error"><?php echo e($errors["email"] ?? ""); ?></span>

                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="01XXXXXXXXX" value="<?php echo e($old["phone"]); ?>">
                <span class="error"><?php echo e($errors["phone"] ?? ""); ?></span>

                <label>Password</label>
                <input type="password" name="password" id="registerPassword" placeholder="Create a password">
                <span class="error"><?php echo e($errors["password"] ?? ""); ?></span>

                <label>Confirm Password</label>
                <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm your password">
                <span class="error" id="confirmError"><?php echo e($errors["confirmPassword"] ?? ""); ?></span>

                <label>Select User Type</label>
                <select name="role">
                    <option value="">Select User Type</option>
                    <?php foreach (["Customer" => "Customer", "Dealer" => "Automobile Dealer", "Mechanic" => "Mechanic"] as $val => $text): ?>
                        <option value="<?php echo $val; ?>" <?php if ($old["role"] == $val) echo "selected"; ?>><?php echo $text; ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="error"><?php echo e($errors["role"] ?? ""); ?></span>

                <button type="submit" class="form-btn">Create Account</button>
            </form>

            <p class="form-link">
                Already have an account?
                <a href="<?php echo url("main","auth","login"); ?>">Login Now</a>
            </p>
            <a href="<?php echo url("main","home"); ?>" class="back-link">Back to Home</a>
        </div>
    </section>
