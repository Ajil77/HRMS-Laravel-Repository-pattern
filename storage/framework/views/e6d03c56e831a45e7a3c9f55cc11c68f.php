
    <div class="card flex-fill">
        <div class="card-body">
            <div class="mb-3 text-center">
                <h6 class="fw-medium text-gray-5 mb-2"><?php echo e(Auth::user()->name); ?></h6>
                
                <div id="clock" class="fw-bold text-dark-5" wire:ignore></div>
            </div>
            
            <div class="attendance-circle-progress mx-auto mb-3" data-value='65'>
                <span class="progress-left">
                    <span class="progress-bar border-success"></span>
                </span>
                <span class="progress-right">
                    <span class="progress-bar border-success"></span>
                </span>
                <div class="avatar avatar-xxl avatar-rounded">
                  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <img src="<?php echo e(!empty($employee['profile']['avatar']) ? asset('storage/' . $employee['profile']['avatar']) : asset('assets/img/profiles/avatar-12.jpg')); ?>" alt="Img">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                </div>
            </div>

            <div class="text-center">
                <div class="badge badge-md badge-primary mb-3">Production Hours <?php echo e($productionTime); ?></div>
                
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($punchInTime): ?>
                    <h6 class="fw-medium d-flex align-items-center justify-content-center mb-3">
                        <i class="ti ti-fingerprint text-success me-1"></i> 
                        Punch In at <?php echo e($punchInTime); ?> 
                    </h6>
                <?php else: ?>
                    <h6 class="fw-medium d-flex align-items-center justify-content-center mb-3">
                        <i class="ti ti-fingerprint text-primary me-1"></i> Not Punched In
                    </h6>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <div id="attendanceContainer">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('error')): ?>
                        <div class="alert alert-danger py-1 small mb-2"><?php echo e(session('error')); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPunchedIn): ?>
                        <button 
                            wire:click="punchOut" 
                            wire:loading.attr="disabled"
                            class="btn btn-danger w-100">
                            <span wire:loading wire:target="punchOut" class="spinner-border spinner-border-sm me-1"></span>
                            Punch Out
                        </button>
                    <?php else: ?>
                        <button 
                            wire:click="punchIn" 
                            wire:loading.attr="disabled"
                            class="btn btn-success w-100">
                            <span wire:loading wire:target="punchIn" class="spinner-border spinner-border-sm me-1"></span>
                            Punch In
                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php /**PATH D:\HRMS\resources\views/livewire/attendance-card.blade.php ENDPATH**/ ?>