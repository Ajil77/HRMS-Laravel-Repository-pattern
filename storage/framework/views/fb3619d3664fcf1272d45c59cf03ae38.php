<div class="noti-content" wire:poll.5s="loadNotification">
    <div class="d-flex flex-column">
        <div class="border-bottom mb-3 pb-3">   
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="d-flex mb-3 align-items-center"> 
                    <span class="avatar avatar-lg me-2 flex-shrink-0">
                        <img src="<?php echo e(asset('assets/img/logo.svg')); ?>" alt="Profile">
                    </span>
                
                    <div class="flex-grow-1 clickit" 
                        data-id="<?php echo e($notification->id); ?>" 
                        data-redirect="<?php echo e($notification->data['redirect_to'] ?? '#'); ?>">
                        <h6><?php echo e($notification->data['title'] ?? 'System Notification'); ?></h6>
                        <p><?php echo $notification->data['message'] ?? ''; ?></p> 
                        <small class="text-muted"><?php echo e($notification->created_at->diffForHumans()); ?></small>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="text-center py-3 text-muted">No notifications found.</p>     
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>    
        </div>
    </div>
</div>
<?php /**PATH C:\Users\ajil2\Downloads\hrms_laravel\resources\views/components/notification-refresh.blade.php ENDPATH**/ ?>