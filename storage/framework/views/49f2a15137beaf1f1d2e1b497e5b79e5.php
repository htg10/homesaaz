<?php $__env->startSection('title', 'HomeSaaz | Change Password'); ?>
<?php $__env->startSection('body_class', 'hs-auth-page'); ?>

<?php $__env->startSection('content'); ?>
<div class="hs-card hs-auth-card">
    <div class="hs-logo">
        <img src="<?php echo e(asset('assets/images/homesaaz-logo.png')); ?>" alt="HomeSaaz">
    </div>

    <div class="hs-auth-box">
        <h2 class="hs-form-title">Change Password</h2>
        <p class="hs-form-subtitle">Update your account password</p>

        <form method="POST" action="<?php echo e(route('password.change')); ?>" autocomplete="off">
            <?php echo csrf_field(); ?>

            <div class="hs-field">
                <label>Current Password <sup>*</sup></label>
                <input type="password" name="current_password" 
                       class="<?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> hs-input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="••••••••" required autocomplete="current-password">
                <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="hs-error-text"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="hs-field">
                <label>New Password <sup>*</sup></label>
                <input type="password" name="new_password" 
                       class="<?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> hs-input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="••••••••" required autocomplete="new-password">
                <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="hs-error-text"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="hs-field">
                <label>Confirm New Password <sup>*</sup></label>
                <input type="password" name="new_password_confirmation" 
                       placeholder="••••••••" required autocomplete="new-password">
            </div>

            <button type="submit" class="hs-submit">Update Password</button>
        </form>

        <div class="hs-auth-links">
            <p><a href="<?php echo e(route('dashboard')); ?>">Back to Dashboard</a></p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\homeSaaz-complete\homeSaaz\resources\views\auth\password.blade.php ENDPATH**/ ?>