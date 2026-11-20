<?php $__env->startSection('title', 'HomeSaaz | Reset Password'); ?>
<?php $__env->startSection('body_class', 'hs-auth-page'); ?>

<?php $__env->startSection('content'); ?>
<div class="hs-card hs-auth-card">
    <div class="hs-logo">
        <img src="<?php echo e(asset('assets/images/homesaaz-logo.png')); ?>" alt="HomeSaaz">
    </div>

    <div class="hs-auth-box">
        <h2 class="hs-form-title">Reset Password</h2>
        <p class="hs-form-subtitle">Enter your new password below</p>

        <form method="POST" action="<?php echo e(route('password.update')); ?>" autocomplete="off">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="token" value="<?php echo e($token); ?>">

            <div class="hs-field">
                <label>Email <sup>*</sup></label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" 
                       class="<?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> hs-input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="your@email.com" required autocomplete="off">
                <?php $__errorArgs = ['email'];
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
                <input type="password" name="password" 
                       class="<?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> hs-input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="••••••••" required autocomplete="new-password">
                <?php $__errorArgs = ['password'];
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
                <label>Confirm Password <sup>*</sup></label>
                <input type="password" name="password_confirmation" 
                       placeholder="••••••••" required autocomplete="new-password">
            </div>

            <button type="submit" class="hs-submit">Reset Password</button>
        </form>

        <div class="hs-auth-links">
            <p><a href="<?php echo e(route('login')); ?>">Back to Login</a></p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\homeSaaz-complete\homeSaaz\resources\views\auth\reset.blade.php ENDPATH**/ ?>