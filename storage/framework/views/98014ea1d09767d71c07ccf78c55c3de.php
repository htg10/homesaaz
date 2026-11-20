<?php $__env->startSection('title', 'HomeSaaz | Forgot Password'); ?>
<?php $__env->startSection('body_class', 'hs-auth-page hs-auth-with-side-image'); ?>

<?php $__env->startSection('content'); ?>
<div class="hs-auth-container">
    
    <!-- <div class="hs-auth-image-side">
        <div class="hs-auth-image-wrap">
            <img src="<?php echo e(asset('assets/images/homesaaz-logo.png')); ?>" alt="HomeSaaz">
        </div>
    </div> -->

    
    <div class="hs-auth-form-side">
        <div class="hs-card hs-auth-card">
            <div class="hs-logo">
                <img src="<?php echo e(asset('assets/images/homesaaz-logo.png')); ?>" alt="HomeSaaz">
            </div>

            <div class="hs-auth-box">
                <h2 class="hs-form-title">Forgot Password</h2>
                <p class="hs-form-subtitle">Enter your email to receive a password reset link</p>

                <form method="POST" action="<?php echo e(route('password.email')); ?>" autocomplete="off">
                    <?php echo csrf_field(); ?>
                    <div class="hs-field">
                        <label>Email <sup>*</sup></label>
                        <input type="email" name="email" class="<?php $__errorArgs = ['email'];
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

                    <button type="submit" class="hs-submit">Send Reset Link</button>
                </form>

                <div class="hs-auth-links">
                    <p><a href="<?php echo e(route('login')); ?>">Back to Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\homeSaaz-complete\homeSaaz\resources\views\auth\forgot.blade.php ENDPATH**/ ?>