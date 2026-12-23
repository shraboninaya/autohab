    <section class="form-section">
        <div class="form-box">
            <h1>Login to AutoHub</h1>
            <p>Enter your account information.</p>

            <?php if ($error !== ""): ?>
                <p class="error"><?php echo e($error); ?></p>
            <?php endif; ?>

            <form method="post" action="<?php echo url("main","auth","login"); ?>">
                <label>Email Address</label>
                <input type="text" name="email" placeholder="Enter your email" value="<?php echo e($email); ?>">

                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password">

                <button type="submit" class="form-btn">Login</button>
            </form>

            <p class="form-link">
                Don't have an account?
                <a href="<?php echo url("main","auth","register"); ?>">Register Now</a>
            </p>
            <a href="<?php echo url("main","home"); ?>" class="back-link">Back to Home</a>
        </div>
    </section>
