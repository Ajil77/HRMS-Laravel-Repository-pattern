

<?php $__env->startSection('title', ' Attendence-Management'); ?>
<link rel="icon" href="assets/img/favicon.png" type="image/x-icon">
<?php $__env->startSection('content'); ?>



     <div class="content">

          <!-- Breadcrumb -->
                <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Employee Attendance</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="#"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Attendance
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Employee Attendance</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                        <div class="me-2 mb-2">
                            <button onclick="exportTable()" class="btn btn-primary mt-1 ms-1">Export Excel</button>
                            <!-- <button onclick="exportPDF()" class="btn btn-primary mt-1 ms-1">Export Pdf</button> -->
                        </div>
                        <div class="mb-2">
                            <a href="#" class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#attendance_report"><i class="ti ti-file-analytics me-2"></i>Report</a>
                        </div>
                        <div class="ms-2 head-icons">
                            <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
								<i class="ti ti-chevrons-up"></i>
							</a>
                        </div>
                    </div>
                </div>
                <!-- /Breadcrumb -->

                <div class="row">
                    <div class="col-xl-3 col-lg-4 d-flex">
                          <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('attendance-card', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1751344597-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
                    </div>
                    <div class="col-xl-9 col-lg-8 d-flex">
                        <div class="row flex-fill">
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="border-bottom mb-2 pb-2">
                                            <span class="avatar avatar-sm bg-primary mb-2"><i class="ti ti-clock-stop"></i></span>
                                            <h2 class="mb-2"><?php echo e(date('H', strtotime($production_time))); ?>/ <span class="fs-20 text-gray-5"> 9</span></h2>
                                            <p class="fw-medium text-truncate">Total Hours Today</p>
                                        </div>
                                        <div>
                                            <p class="d-flex align-items-center fs-13">
                                                <span class="avatar avatar-xs rounded-circle bg-success flex-shrink-0 me-2">
													<i class="ti ti-arrow-up fs-12"></i>
												</span>
                                                <span>5% This Week</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="border-bottom mb-2 pb-2">
                                            <span class="avatar avatar-sm bg-dark mb-2"><i class="ti ti-clock-up"></i></span>
                                            <h2 class="mb-2">10 / <span class="fs-20 text-gray-5"> 40</span></h2>
                                            <p class="fw-medium text-truncate">Total Hours Week</p>
                                        </div>
                                        <div>
                                            <p class="d-flex align-items-center fs-13">
                                                <span class="avatar avatar-xs rounded-circle bg-success flex-shrink-0 me-2">
													<i class="ti ti-arrow-up fs-12"></i>
												</span>
                                                <span>7% Last Week</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="border-bottom mb-2 pb-2">
                                            <span class="avatar avatar-sm bg-info mb-2"><i class="ti ti-calendar-up"></i></span>
                                            <h2 class="mb-2">75 / <span class="fs-20 text-gray-5"> 98</span></h2>
                                            <p class="fw-medium text-truncate">Total Hours Month</p>
                                        </div>
                                        <div>
                                            <p class="d-flex align-items-center fs-13 text-truncate">
                                                <span class="avatar avatar-xs rounded-circle bg-danger flex-shrink-0 me-2">
													<i class="ti ti-arrow-down fs-12"></i>
												</span>
                                                <span>8% Last Month</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="border-bottom mb-2 pb-2">
                                            <span class="avatar avatar-sm bg-pink mb-2"><i class="ti ti-calendar-star"></i></span>
                                            <h2 class="mb-2">16 / <span class="fs-20 text-gray-5"> 28</span></h2>
                                            <p class="fw-medium text-truncate">Overtime this Month</p>
                                        </div>
                                        <div>
                                            <p class="d-flex align-items-center fs-13 text-truncate">
                                                <span class="avatar avatar-xs rounded-circle bg-danger flex-shrink-0 me-2">
													<i class="ti ti-arrow-down fs-12"></i>
												</span>
                                                <span>6% Last Month</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-xl-3">
                                                <div class="mb-3">
                                                    <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-dark-transparent me-1"></i>Total Working hours</p>
                                                    <h3>12h 36m</h3>
                                                </div>
                                            </div>
                                            <div class="col-xl-3">
                                                <div class="mb-3">
                                                    <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-success me-1"></i>Productive Hours</p>
                                                    <h3>08h 36m</h3>
                                                </div>
                                            </div>
                                            <div class="col-xl-3">
                                                <div class="mb-3">
                                                    <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-warning me-1"></i>Break hours</p>
                                                    <h3>22m 15s</h3>
                                                </div>
                                            </div>
                                            <div class="col-xl-3">
                                                <div class="mb-3">
                                                    <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-info me-1"></i>Overtime</p>
                                                    <h3>02h 15m</h3>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="progress bg-transparent-dark mb-3" style="height: 24px;">
                                                    <div class="progress-bar bg-white rounded" role="progressbar" style="width: 18%;"></div>
                                                    <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 18%;"></div>
                                                    <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 5%;"></div>
                                                    <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 28%;"></div>
                                                    <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 17%;"></div>
                                                    <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 22%;"></div>
                                                    <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 5%;"></div>
                                                    <div class="progress-bar bg-info rounded me-2" role="progressbar" style="width: 3%;"></div>
                                                    <div class="progress-bar bg-info rounded" role="progressbar" style="width: 2%;"></div>
                                                    <div class="progress-bar bg-white rounded" role="progressbar" style="width: 18%;"></div>
                                                </div>

                                            </div>
                                            <div class="co-md-12">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                                    <span class="fs-10">06:00</span>
                                                    <span class="fs-10">07:00</span>
                                                    <span class="fs-10">08:00</span>
                                                    <span class="fs-10">09:00</span>
                                                    <span class="fs-10">10:00</span>
                                                    <span class="fs-10">11:00</span>
                                                    <span class="fs-10">12:00</span>
                                                    <span class="fs-10">01:00</span>
                                                    <span class="fs-10">02:00</span>
                                                    <span class="fs-10">03:00</span>
                                                    <span class="fs-10">04:00</span>
                                                    <span class="fs-10">05:00</span>
                                                    <span class="fs-10">06:00</span>
                                                    <span class="fs-10">07:00</span>
                                                    <span class="fs-10">08:00</span>
                                                    <span class="fs-10">09:00</span>
                                                    <span class="fs-10">10:00</span>
                                                    <span class="fs-10">11:00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                        <h5>Employee Attendance</h5>
                        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                            <div class="me-3">
                                <div class="input-icon position-relative">
                                    <span class="input-icon-addon">
										<i class="ti ti-calendar text-gray-9"></i>
									</span>
                                    <input type="text" class="form-control date-range bookingrange" placeholder="dd/mm/yyyy - dd/mm/yyyy">
                                </div>
                            </div>                         
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="custom-datatable-filter table-responsive">
                         
                            <table class="table datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                    </tr>
                                </thead>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tbody>
                                    <tr>    
                                        <td>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data->date): ?>
                                            <h6><?php echo e($data->date->format('d-m-y')); ?></h6>
                                            <?php else: ?>
                                            <h6>N/A</h6>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data->punch_in): ?>
                                           <span class="text-dark fw-medium"><?php echo e(date('h:i A', strtotime($data->punch_in))); ?></span>
                                            <?php else: ?>
                                            <h6>N/A</h6>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> 
                                        </td>
                                        <td>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data->punch_out): ?>
                                            <span class="text-dark fw-medium"><?php echo e(date('h:i A', strtotime($data->punch_out))); ?></span>
                                           <?php else: ?>
                                            <h6>N/A</h6>
                                         
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> 
                                        </td>
                                    </tr>
                                     <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </tbody>
                            </table>
                           
                          
                          
                           
                        </div>
                    </div>
                </div>

            </div>
  <!-- Attendance Report -->
        <div class="modal fade" id="attendance_report">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Attendance</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
                    <div class="modal-body">
                        <div class="card shadow-none bg-transparent-light">
                            <div class="card-body pb-1">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="mb-3">
                                            <span>Date</span>
                                            <p class="text-gray-9 fw-medium">15 Apr 2025</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="mb-3">
                                            <span>Punch in at</span>
                                            <p class="text-gray-9 fw-medium">09:00 AM</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="mb-3">
                                            <span>Punch out at</span>
                                            <p class="text-gray-9 fw-medium">06:45 PM</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="mb-3">
                                            <span>Status</span>
                                            <p class="text-gray-9 fw-medium">Present</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card shadow-none border mb-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-3">
                                        <div class="mb-4">
                                            <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-dark-transparent me-1"></i>Total Working hours</p>
                                            <h3>12h 36m</h3>
                                        </div>
                                    </div>
                                    <div class="col-xl-3">
                                        <div class="mb-4">
                                            <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-success me-1"></i>Productive Hours</p>
                                            <h3>08h 36m</h3>
                                        </div>
                                    </div>
                                    <div class="col-xl-3">
                                        <div class="mb-4">
                                            <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-warning me-1"></i>Break hours</p>
                                            <h3>22m 15s</h3>
                                        </div>
                                    </div>
                                    <div class="col-xl-3">
                                        <div class="mb-4">
                                            <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-info me-1"></i>Overtime</p>
                                            <h3>02h 15m</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8 mx-auto">
                                        <div class="progress bg-transparent-dark mb-3" style="height: 24px;">
                                            <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 18%;"></div>
                                            <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 5%;"></div>
                                            <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 28%;"></div>
                                            <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 17%;"></div>
                                            <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 22%;"></div>
                                            <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 5%;"></div>
                                            <div class="progress-bar bg-info rounded me-2" role="progressbar" style="width: 3%;"></div>
                                            <div class="progress-bar bg-info rounded" role="progressbar" style="width: 2%;"></div>
                                        </div>

                                    </div>
                                    <div class="co-md-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="fs-10">06:00</span>
                                            <span class="fs-10">07:00</span>
                                            <span class="fs-10">08:00</span>
                                            <span class="fs-10">09:00</span>
                                            <span class="fs-10">10:00</span>
                                            <span class="fs-10">11:00</span>
                                            <span class="fs-10">12:00</span>
                                            <span class="fs-10">01:00</span>
                                            <span class="fs-10">02:00</span>
                                            <span class="fs-10">03:00</span>
                                            <span class="fs-10">04:00</span>
                                            <span class="fs-10">05:00</span>
                                            <span class="fs-10">06:00</span>
                                            <span class="fs-10">07:00</span>
                                            <span class="fs-10">08:00</span>
                                            <span class="fs-10">09:00</span>
                                            <span class="fs-10">10:00</span>
                                            <span class="fs-10">11:00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- /Attendance Report -->






<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>




<!-- <script>
    $(document).ready(function(){
         $('.attendance-form').on('submit', function(e) {
        e.preventDefault(); // Stop page reload
        $('#in-btn').on('click',function(){
            $('#outForm').show();
            $('#inForm').hide();
        })
        $('#out-btn').on('click',function(){
            $('#inForm').show();
            $('#outForm').hide();
        })
});

    });
</script> -->









<!-- 
<script>
$(document).ready(function() {
    $('.attendance-form').on('submit', function(e) {
        e.preventDefault();

        var $form = $(this);
        var url = $form.attr('action');

        $.ajax({
            type: "POST",
            url: url,
            data: $form.serialize(), 
            success: function(response) {
                $('#inForm, #outForm').toggle();
              
            },
            error: function() {
                alert("Error updating attendance.");
            }
        });
    });
});
 -->

<!-- <script>
    $(document).ready(function(){
        $('#punchIn').on('click',function(){
            $('#punchIn').prop('disabled',true);
            $('#punchOut').prop('disabled',false); 
        })
        $('#punchOut').click(function(){
             $('#punchOut').attr('disabled', false);
             $('#punchIn').attr('disabled', true);

        })
    })
</script> -->





<script>
function updateClock() {
    const now = new Date();
    const utcString = now.toUTCString(); 
    document.getElementById('clock').innerText = utcString;
}
setInterval(updateClock, 1000);
updateClock(); 
</script>

<script>

    //excel export
function exportTable() {
    let table = document.querySelector('.datatable').outerHTML;
    let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(table);
    let a = document.createElement('a');
    a.href = url;
    a.download = 'Attendance_Reports.xls';
    a.click();
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\HRMS\resources\views/Hrm/attendance-managment.blade.php ENDPATH**/ ?>