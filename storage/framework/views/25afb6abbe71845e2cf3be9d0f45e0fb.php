<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?>|SmartHR </title>

    <meta name="description" content="SmartHR - An advanced Bootstrap 5 admin dashboard template for HRM and CRM. Ideal for managing employee records, payroll, attendance, recruitment, and team performance with an intuitive and responsive design. Perfect for HR teams and business managers looking to streamline workforce management.">
    <meta name="keywords" content="HR dashboard template, HRM admin template, Bootstrap 5 HR dashboard, workforce management dashboard, employee management system, payroll dashboard, HR analytics, admin dashboard, CRM admin template, human resources management, HR admin template, team management dashboard, recruitment dashboard, employee attendance system, performance management, HR CRM, HR dashboard HTML, Bootstrap HR template, employee engagement, HR software, project management dashboard">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">

<link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('assets/img/apple-touch-icon.png')); ?>">
<img src="<?php echo e(asset('assets/img/logo.svg')); ?>" alt="Logo">
<!-- Favicon -->
<link rel="icon" href="<?php echo e(asset('assets/img/favicon.png')); ?>" type="image/x-icon">
<link rel="shortcut icon" href="<?php echo e(asset('assets/img/favicon.png')); ?>" type="image/x-icon">


  <script>
        window.APP_URL = "<?php echo e(url('/')); ?>";
    </script>

<!-- Theme Script js -->
<script src="<?php echo e(asset('assets/js/theme-script.js')); ?>"></script>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>">

<!-- Feather CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/icons/feather/feather.css')); ?>">

<!-- Tabler Icon CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/tabler-icons/tabler-icons.min.css')); ?>">

<!-- Select2 CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/select2/css/select2.min.css')); ?>">

<!-- Datetimepicker CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap-datetimepicker.min.css')); ?>">

<!-- Bootstrap Tagsinput CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')); ?>">

<!-- Summernote CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/summernote/summernote-lite.min.css')); ?>">

<!-- Daterangepikcer CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/daterangepicker/daterangepicker.css')); ?>">

<!-- Color Picker Css -->
<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/flatpickr/flatpickr.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('assets/plugins/@simonwep/pickr/themes/nano.min.css')); ?>">

<!-- Main CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
<!-- CDN for Tabler Icons -->
<link rel="stylesheet" href="<?php echo e('https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.35.0/tabler-icons.min.css'); ?>">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="<?php echo e('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css'); ?>">

        <!-- cdn for the apex chart -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- cdn for the icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.35.0/tabler-icons.min.css" />
     <!-- font icon another link -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


<!-- for ckeditor summernote -->
    <!-- Summernote CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugins/summernote/summernote-lite.min.css')); ?>">
      <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

  </head>
<body>
 <div id="global-loader">
        <div class="page-loader"></div>
    </div>
      <!-- Main Wrapper -->
    <div class="main-wrapper">

      <?php echo $__env->make('layouts/header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
 
     <?php echo $__env->make('layouts/sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
     

<div class="page-wrapper">
 <?php echo $__env->yieldContent('content'); ?>

 <style>
  .page-wrapper {
    min-height: 100vh !important;
    height: auto !important;
  }

 </style>
  <?php echo $__env->make('layouts/footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <!-- /Main Wrapper -->
</div>
   
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>

<script src="<?php echo e(asset('assets/js/jquery-3.7.1.min.js')); ?>"></script>

<!-- Bootstrap Core JS -->
<script src="<?php echo e(asset('assets/js/bootstrap.bundle.min.js')); ?>"></script>

<!-- Feather Icon JS -->
<script src="<?php echo e(asset('assets/js/feather.min.js')); ?>"></script>

<!-- Slimscroll JS -->
<script src="<?php echo e(asset('assets/js/jquery.slimscroll.min.js')); ?>"></script>

<!-- Chart JS -->

<script src="<?php echo e(asset('assets/plugins/apexchart/chart-data.js')); ?>"></script>

<script src="<?php echo e(asset('assets/plugins/chartjs/chart.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/plugins/chartjs/chart-data.js')); ?>"></script>

<!-- Datetimepicker JS -->
<script src="<?php echo e(asset('assets/js/moment.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/bootstrap-datetimepicker.min.js')); ?>"></script>

<!-- Daterangepikcer JS -->
<script src="<?php echo e(asset('assets/plugins/daterangepicker/daterangepicker.js')); ?>"></script>

<!-- Summernote JS -->
<script src="<?php echo e(asset('assets/plugins/summernote/summernote-lite.min.js')); ?>"></script>

<!-- Bootstrap Tagsinput JS -->
<script src="<?php echo e(asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js')); ?>"></script>

<!-- Select2 JS -->
<script src="<?php echo e(asset('assets/plugins/select2/js/select2.min.js')); ?>"></script>

<!-- Color Picker JS -->
<script src="<?php echo e(asset('assets/plugins/@simonwep/pickr/pickr.es5.min.js')); ?>"></script>

<!-- Custom JS -->
<script src="<?php echo e(asset('assets/js/todo.js')); ?>"></script>

<!-- Datatable JS -->
<script src="<?php echo e(asset('assets/js/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/dataTables.bootstrap5.min.js')); ?>"></script>

<!-- Main Script JS -->
<script src="<?php echo e(asset('assets/js/script.js')); ?>"></script>

<!-- for ckeditor summernote -->
    <!-- Summernote JS -->
    <script src="<?php echo e(asset('assets/plugins/summernote/summernote-lite.min.js')); ?>"></script>
      <!-- Drag Card -->
    <script src="<?php echo e(asset('assets/js/jquery-ui.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jquery.ui.touch-punch.min.js')); ?> ">

    </script>
    <script src="<?php echo e(asset('assets/js/kanban.js')); ?> "></script>

  <script src="<?php echo e(asset('assets/js/chat.js')); ?>"></script>
   
  <?php echo $__env->yieldPushContent('specific_scripts'); ?>
<?php /**PATH C:\Users\ajil2\Downloads\hrms_laravel\resources\views/layouts/master.blade.php ENDPATH**/ ?>