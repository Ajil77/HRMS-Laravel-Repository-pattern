<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal | Career SmartHR</title>

    <meta name="description" content="SmartHR - An advanced Bootstrap 5 admin dashboard template for HRM and CRM. Ideal for managing employee records, payroll, attendance, recruitment, and team performance with an intuitive and responsive design. Perfect for HR teams and business managers looking to streamline workforce management.">
    <meta name="keywords" content="HR dashboard template, HRM admin template, Bootstrap 5 HR dashboard, workforce management dashboard, employee management system, payroll dashboard, HR analytics, admin dashboard, CRM admin template, human resources management, HR admin template, team management dashboard, recruitment dashboard, employee attendance system, performance management, HR CRM, HR dashboard HTML, Bootstrap HR template, employee engagement, HR software, project management dashboard">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">

<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/apple-touch-icon.png') }}">
<!-- <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo"> -->
<!-- Favicon -->
<link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon">
<link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon">


  <script>
        window.APP_URL = "{{ url('/') }}";
    </script>

<!-- Theme Script js -->
<script src="{{ asset('assets/js/theme-script.js') }}"></script>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

<!-- Feather CSS -->
<link rel="stylesheet" href="{{ asset('assets/plugins/icons/feather/feather.css') }}">

<!-- Tabler Icon CSS -->
<link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">

<!-- Select2 CSS -->
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">

<!-- Datetimepicker CSS -->
<link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">

<!-- Bootstrap Tagsinput CSS -->
<link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

<!-- Summernote CSS -->
<link rel="stylesheet" href="{{ asset('assets/plugins/summernote/summernote-lite.min.css') }}">

<!-- Daterangepikcer CSS -->
<link rel="stylesheet" href="{{ asset('assets/plugins/daterangepicker/daterangepicker.css') }}">

<!-- Color Picker Css -->
<link rel="stylesheet" href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/@simonwep/pickr/themes/nano.min.css') }}">

<!-- Main CSS -->
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<!-- CDN for Tabler Icons -->
<link rel="stylesheet" href="{{ 'https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.35.0/tabler-icons.min.css' }}">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="{{ 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css' }}">

        <!-- cdn for the apex chart -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- cdn for the icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.35.0/tabler-icons.min.css" />
     <!-- font icon another link -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


<!-- for ckeditor summernote -->
    <!-- Summernote CSS -->
    <link rel="stylesheet" href="{{asset('assets/plugins/summernote/summernote-lite.min.css')}}">
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --bg-soft: #f8fafc;
        }

        body { background-color: var(--bg-soft);font-family: 'Inter', sans-serif;color: #1e293b;}

        /* Modern Hero & Search */
        .hero-section { background: #ffffff;padding: 0 0 10px; border-bottom: 1px solid #e2e8f0; }

        .search-wrapper { background: #fff; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);border: 1px solid #e2e8f0;padding: 8px;}

        /* Professional Card Design */
        .job-card { border: 1px solid #e2e8f0; border-radius: 12px;background: #fff; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);display: flex;flex-direction: column; height: 100%; }

        .job-card:hover { transform: translateY(-4px);box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);border-color: var(--primary-color);}

        .company-logo {width: 50px;height: 50px; border-radius: 10px; object-fit: cover;background: #f1f5f9;}

        .badge-type { background: #eef2ff;color: var(--primary-color);font-weight: 600; font-size: 11px; padding: 5px 12px;border-radius: 6px; }
        .salary-text {color: #059669;font-weight: 700;font-size: 0.95rem;}
        .form-control:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);}.btn-primary {background-color: var(--primary-color)border: none;padding: 10px 20px;font-weight: 600; border-radius: 8px;
        }
        .btn-primary:hover {background-color: var(--primary-hover);}
    </style>
</head>
<body>
 <div id="global-loader" style="display: none;">
        <div class="page-loader"></div>
    </div>
<!-- HERO -->
<section class="hero-section text-center">
    <div class="container">
       <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo" class="pt-3 mb-3 img-fluid" >
        <p class="text-muted mb-5">Join with us</p>
         
        <div class="search-wrapper mx-auto col-lg-8">
            <form action="{{ route('jobportal') }}" method="GET">
            <div class="row g-2">
              
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0"><i class="ti ti-briefcase text-muted"></i></span>
                         <input type="text" name="title" value="{{ request('title') }}" class="form-control border-0 shadow-none" placeholder="Job title">
                    </div>
                </div>
                <div class="col-md-4 border-start">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0"><i class="ti ti-map-pin text-muted"></i></span>
                         <input type="text" name="city" value="{{ request('city') }}" class="form-control border-0 shadow-none" placeholder="City/Location">
                    </div>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100 h-100 px-4">Search Jobs</button>
                </div>
                
            </div>
            </form>
        </div>
    </div>
</section>
 @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="ti ti-x"></i></button>
    </div>
   @endif
<!-- JOB GRID -->
<div class="container py-5">
    <h2 class="text-bold text-center mb-4">OUR JOB OPENINGS</h2>
    <div class="row g-4">
        @forelse($jobs as $job)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="job-card p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                   
                    <img src="{{ $job->jobimage ? asset('storage/' . $job->jobimage) : asset('assets/img/bg/noimage.png') }}"  class="company-logo">
                    <span class="badge-type">{{$job->jobtype}}</span>
                </div>
                <h5 class="fw-bold mb-1">{{$job->title}}</h5>
                <p class="text-muted small mb-4 text-bold">Skills: <span class="text-dark fw-medium">{{$job->skills}}</span></p>

                <div class="mb-4">
                    <div class="d-flex align-items-center text-muted small mb-2">
                        <i class="ti ti-map-pin me-2"></i> {{$job->city}}, {{$job->country}}
                    </div>
                    <div class="d-flex align-items-center text-muted small">
                       <i class="ti ti-clock me-2"></i>
                        @if($job->experience=="Entry Level") 0-1 Yr Exp
                        @elseif($job->experience=="Mid Level") 2-5 Yrs Exp
                        @else 5+ Yrs Exp @endif
                    </div>
                    <div class="d-flex align-items-center text-muted small">
                        <i class="ti ti-hourglass-high me-2"></i> Last date : {{$job->expire_date}}
                      
                    </div>
                </div>

            <div class="mt-auto pt-3 border-top">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="salary-info">
                    <div class="text-muted small">Monthly Salary:</div>
                    <div class="fw-bold salary-text">₹{{ $job->minsalary }} - ₹{{$job->maxsalary }}</div>
                </div>
            </div>
            <a href="#" 
            data-bs-toggle="modal" 
            data-bs-target="#apply_modal"
            data-id="{{$job->id}}" 
            class="btn btn-primary btn-sm clickit">
            Apply Now
            </a>
        </div>

    </div>
        </div>
         @empty
            <div class="container py-5">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 text-center">
                        <div class="card shadow-sm border-0 rounded-3 p-4">
                            <div class="card-body">
                                <!-- Icon -->
                                <div class="mb-4 text-primary">
                                    <i class="ti ti-search" style="font-size: 3rem;"></i>
                                </div>
                                <!-- Heading -->
                                <h2 class="card-title fw-bold text-dark">No job openings found</h2>
                                <!-- Description -->
                                <p class="card-text text-muted mb-4">
                                    We couldn't find any positions matching your search.
                                </p>
                                <a href="{{url()->current()}}" class="btn btn-primary btn-md rounded-pill px-4">
                                    Clear Search
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse

       
</div>
<br>
<br>

            <div class="content mb-5">
                <div class="card container-fluid">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                            <h5>OUR Blogs </h5>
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
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-xxl-4 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-sec w-100 position-relative mb-3">
                                    <a href="#"><img src="assets/img/blogs/blog-01.jpg" class="img-fluid rounded w-100" alt="img"></a>
                                    <div class="">
                                        <a href="#" class="trend-tag badge bg-info-transparent fs-10 fw-medium">Evlovution</a>
                                        <span class="badge badge-success dot-icon"><i class="ti ti-point-filled"></i> Active</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2 d-flex align-items-center"><i class="ti ti-calendar me-1"></i> 05 Oct 2024</span>
                                        <a href="javascript:void(0);" class="border-start link-default fs-14 fw-normal ps-2 me-2 text-truncate"><img src="assets/img/users/user-02.jpg" class="avatar avatar-xs rounded-circle me-2 flex-shrink-0" alt="Img">Gertrude Bowie</a>
                                    </div>
                                    
                                </div>
                                <div class="border-bottom mb-3">
                                    <h5 class="mb-3">
                                        <a href="#" class="fs-16 fw-medium text-truncate">The Evolution of HRMS: Manual to Digital</a>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-center">
                                    <div class="me-3">
                                        <h6 class="fs-14 fw-medium">3000</h6>
                                        <span class="fs-12 fw-normal">Likes</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">454</h6>
                                        <span class="fs-12 fw-normal">Comments</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">102</h6>
                                        <span class="fs-12 fw-normal">Share</span>
                                    </div>
                                    <div class="border-start text-gray ps-3">
                                        <h6 class="fs-14 fw-medium">350</h6>
                                        <span class="fs-12 fw-normal">Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-sec w-100 position-relative mb-3">
                                    <a href="#"><img src="assets/img/blogs/blog-02.jpg" class="img-fluid rounded w-100" alt="img"></a>
                                    <div class="">
                                        <a href="#" class="trend-tag badge bg-info-transparent fs-10 fw-medium">Guide</a>
                                        <span class="badge badge-success dot-icon"><i class="ti ti-point-filled"></i> Active</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2 d-flex align-items-center"><i class="ti ti-calendar me-1"></i> 05 Oct 2024</span>
                                        <a href="javascript:void(0);" class="border-start link-default fs-14 fw-normal ps-2 me-2 text-truncate"><img src="assets/img/users/user-03.jpg" class="avatar avatar-xs rounded-circle me-2 flex-shrink-0" alt="Img">Edward Marcus</a>
                                    </div>
                                </div>
                                <div class="border-bottom mb-3">
                                    <h5 class="mb-3">
                                        <a href="#" class="fs-16 fw-medium text-truncate">HRMS Implementation: Step-by-Step Guide</a>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-center">
                                    <div class="me-3">
                                        <h6 class="fs-14 fw-medium">2458</h6>
                                        <span class="fs-12 fw-normal">Likes</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">524</h6>
                                        <span class="fs-12 fw-normal">Comments</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">248</h6>
                                        <span class="fs-12 fw-normal">Share</span>
                                    </div>
                                    <div class="border-start text-gray ps-3">
                                        <h6 class="fs-14 fw-medium">450</h6>
                                        <span class="fs-12 fw-normal">Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-sec w-100 position-relative mb-3">
                                    <a href="#"><img src="assets/img/blogs/blog-03.jpg" class="img-fluid rounded w-100" alt="img"></a>
                                    <div class="">
                                        <a href="#" class="trend-tag badge bg-info-transparent fs-10 fw-medium">Security</a>
                                        <span class="badge badge-success dot-icon"><i class="ti ti-point-filled"></i> Active</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2 d-flex align-items-center"><i class="ti ti-calendar me-1"></i> 05 Oct 2024</span>
                                        <a href="javascript:void(0);" class="border-start link-default fs-14 fw-normal ps-2 me-2 text-truncate"><img src="assets/img/users/user-05.jpg" class="avatar avatar-xs rounded-circle me-2 flex-shrink-0" alt="Img">Mark Phillips</a>
                                    </div>
                                </div>
                                <div class="border-bottom mb-3">
                                    <h5 class="mb-3">
                                        <a href="#" class="fs-16 fw-medium text-truncate"> Data Security in HRMS: What Matters</a>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-center">
                                    <div class="me-3">
                                        <h6 class="fs-14 fw-medium">3000</h6>
                                        <span class="fs-12 fw-normal">Likes</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">454</h6>
                                        <span class="fs-12 fw-normal">Comments</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">102</h6>
                                        <span class="fs-12 fw-normal">Share</span>
                                    </div>
                                    <div class="border-start text-gray ps-3">
                                        <h6 class="fs-14 fw-medium">350</h6>
                                        <span class="fs-12 fw-normal">Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-sec w-100 position-relative mb-3">
                                    <a href="#"><img src="assets/img/blogs/blog-04.jpg" class="img-fluid rounded w-100" alt="img"></a>
                                    <div class="">
                                        <a href="#" class="trend-tag badge bg-info-transparent fs-10 fw-medium">Recruitment</a>
                                        <span class="badge badge-success dot-icon"><i class="ti ti-point-filled"></i> Active</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2 d-flex align-items-center"><i class="ti ti-calendar me-1"></i> 05 Oct 2024</span>
                                        <a href="javascript:void(0);" class="border-start link-default fs-14 fw-normal ps-2 me-2 text-truncate"><img src="assets/img/users/user-04.jpg" class="avatar avatar-xs rounded-circle me-2 flex-shrink-0" alt="Img">Nidia Hale</a>
                                    </div>
        
                                </div>
                                <div class="border-bottom mb-3">
                                    <h5 class="mb-3">
                                        <a href="#" class="fs-16 fw-medium text-truncate">  Improving Recruitment with HRMS</a>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-center">
                                    <div class="me-3">
                                        <h6 class="fs-14 fw-medium">3200</h6>
                                        <span class="fs-12 fw-normal">Likes</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">424</h6>
                                        <span class="fs-12 fw-normal">Comments</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">402</h6>
                                        <span class="fs-12 fw-normal">Share</span>
                                    </div>
                                    <div class="border-start text-gray ps-3">
                                        <h6 class="fs-14 fw-medium">250</h6>
                                        <span class="fs-12 fw-normal">Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-sec w-100 position-relative mb-3">
                                    <a href="#"><img src="assets/img/blogs/blog-05.jpg" class="img-fluid rounded w-100" alt="img"></a>
                                    <div class="">
                                        <a href="#" class="trend-tag badge bg-info-transparent fs-10 fw-medium">Implementation</a>
                                        <span class="badge badge-success dot-icon"><i class="ti ti-point-filled"></i> Active</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2 d-flex align-items-center"><i class="ti ti-calendar me-1"></i> 05 Oct 2024</span>
                                        <a href="javascript:void(0);" class="border-start link-default fs-14 fw-normal ps-2 me-2 text-truncate"><img src="assets/img/users/user-06.jpg" class="avatar avatar-xs rounded-circle me-2 flex-shrink-0" alt="Img">Rebecca Dale</a>
                                    </div>
                                </div>
                                <div class="border-bottom mb-3">
                                    <h5 class="mb-3">
                                        <a href="#" class="fs-16 fw-medium text-truncate"> Impact of HRMS on Company Culture</a>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-center">
                                    <div class="me-3">
                                        <h6 class="fs-14 fw-medium">2200</h6>
                                        <span class="fs-12 fw-normal">Likes</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">224</h6>
                                        <span class="fs-12 fw-normal">Comments</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">122</h6>
                                        <span class="fs-12 fw-normal">Share</span>
                                    </div>
                                    <div class="border-start text-gray ps-3">
                                        <h6 class="fs-14 fw-medium">450</h6>
                                        <span class="fs-12 fw-normal">Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-sec w-100 position-relative mb-3">
                                    <a href="#"><img src="assets/img/blogs/blog-06.jpg" class="img-fluid rounded w-100" alt="img"></a>
                                    <div class="">
                                        <a href="#" class="trend-tag badge bg-info-transparent fs-10 fw-medium">Benefits</a>
                                        <span class="badge badge-success dot-icon"><i class="ti ti-point-filled"></i> Active</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2 d-flex align-items-center"><i class="ti ti-calendar me-1"></i> 05 Oct 2024</span>
                                        <a href="javascript:void(0);" class="border-start link-default fs-14 fw-normal ps-2 me-2 text-truncate"><img src="assets/img/users/user-08.jpg" class="avatar avatar-xs rounded-circle me-2 flex-shrink-0" alt="Img">Jimmy Johnson</a>
                                    </div>
                                    
                                </div>
                                <div class="border-bottom mb-3">
                                    <h5 class="mb-3">
                                        <a href="#" class="fs-16 fw-medium text-truncate">Key Benefits of Implementing HRMS</a>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-center">
                                    <div class="me-3">
                                        <h6 class="fs-14 fw-medium">2800</h6>
                                        <span class="fs-12 fw-normal">Likes</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">284</h6>
                                        <span class="fs-12 fw-normal">Comments</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">182</h6>
                                        <span class="fs-12 fw-normal">Share</span>
                                    </div>
                                    <div class="border-start text-gray ps-3">
                                        <h6 class="fs-14 fw-medium">680</h6>
                                        <span class="fs-12 fw-normal">Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-sec w-100 position-relative mb-3">
                                    <a href="#"><img src="assets/img/blogs/blog-07.jpg" class="img-fluid rounded w-100" alt="img"></a>
                                    <div class="">
                                        <a href="#" class="trend-tag badge bg-info-transparent fs-10 fw-medium">Management</a>
                                        <span class="badge badge-success dot-icon"><i class="ti ti-point-filled"></i> Active</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2 d-flex align-items-center"><i class="ti ti-calendar me-1"></i> 05 Oct 2024</span>
                                        <a href="javascript:void(0);" class="border-start link-default fs-14 fw-normal ps-2 me-2 text-truncate"><img src="assets/img/users/user-07.jpg" class="avatar avatar-xs rounded-circle me-2 flex-shrink-0" alt="Img">Stanley Pierre</a>
                                    </div>
                                   
                                </div>
                                <div class="border-bottom mb-3">
                                    <h5 class="mb-3">
                                        <a href="#" class="fs-16 fw-medium text-truncate">Why Your Company Needs a HRMS</a>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-center">
                                    <div class="me-3">
                                        <h6 class="fs-14 fw-medium">4800</h6>
                                        <span class="fs-12 fw-normal">Likes</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">484</h6>
                                        <span class="fs-12 fw-normal">Comments</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">490</h6>
                                        <span class="fs-12 fw-normal">Share</span>
                                    </div>
                                    <div class="border-start text-gray ps-3">
                                        <h6 class="fs-14 fw-medium">850</h6>
                                        <span class="fs-12 fw-normal">Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-sec w-100 position-relative mb-3">
                                    <a href="#"><img src="assets/img/blogs/blog-08.jpg" class="img-fluid rounded w-100" alt="img"></a>
                                    <div class="">
                                        <a href="#" class="trend-tag badge bg-info-transparent fs-10 fw-medium">Management</a>
                                        <span class="badge badge-success dot-icon"><i class="ti ti-point-filled"></i> Active</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2 d-flex align-items-center"><i class="ti ti-calendar me-1"></i> 05 Oct 2024</span>
                                        <a href="javascript:void(0);" class="border-start link-default fs-14 fw-normal ps-2 me-2 text-truncate"><img src="assets/img/users/user-10.jpg" class="avatar avatar-xs rounded-circle me-2 flex-shrink-0" alt="Img">Alice Garcia</a>
                                    </div>
                                   
                                </div>
                                <div class="border-bottom mb-3">
                                    <h5 class="mb-3">
                                        <a href="#" class="fs-16 fw-medium text-truncate">Scaling Your HR Operations with HRMS</a>
                                
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-center">
                                    <div class="me-3">
                                        <h6 class="fs-14 fw-medium">3000</h6>
                                        <span class="fs-12 fw-normal">Likes</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">454</h6>
                                        <span class="fs-12 fw-normal">Comments</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">102</h6>
                                        <span class="fs-12 fw-normal">Share</span>
                                    </div>
                                    <div class="border-start text-gray ps-3">
                                        <h6 class="fs-14 fw-medium">350</h6>
                                        <span class="fs-12 fw-normal">Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-sec w-100 position-relative mb-3">
                                    <a href="#"><img src="assets/img/blogs/blog-09.jpg" class="img-fluid rounded w-100" alt="img"></a>
                                    <div class="">
                                        <a href="#" class="trend-tag badge bg-info-transparent fs-10 fw-medium">Management</a>
                                        <span class="badge badge-success dot-icon"><i class="ti ti-point-filled"></i> Active</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2 d-flex align-items-center"><i class="ti ti-calendar me-1"></i> 05 Oct 2024</span>
                                        <a href="javascript:void(0);" class="border-start link-default fs-14 fw-normal ps-2 me-2 text-truncate"><img src="assets/img/users/user-09.jpg" class="avatar avatar-xs rounded-circle me-2 flex-shrink-0" alt="Img">James Currier</a>
                                    </div>
                                   
                                </div>
                                <div class="border-bottom mb-3">
                                    <h5 class="mb-3">
                                        <a href="#" class="fs-16 fw-medium text-truncate">How HRMS Drives Organizational Success</a>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-center">
                                    <div class="me-3">
                                        <h6 class="fs-14 fw-medium">4000</h6>
                                        <span class="fs-12 fw-normal">Likes</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">554</h6>
                                        <span class="fs-12 fw-normal">Comments</span>
                                    </div>
                                    <div class="border-start text-gray ps-3 me-3">
                                        <h6 class="fs-14 fw-medium">202</h6>
                                        <span class="fs-12 fw-normal">Share</span>
                                    </div>
                                    <div class="border-start text-gray ps-3">
                                        <h6 class="fs-14 fw-medium">450</h6>
                                        <span class="fs-12 fw-normal">Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mb-4">
                    <a href="#" class="btn btn-white border"><i class="ti ti-loader-3 text-primary me-2"></i>Load More</a>
                </div>
            </div>

    <!-- Apply Job Modal -->
    <div class="modal fade" id="apply_modal" >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="applyJobLabel">Submit Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('apply-job')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="job_id" id="job_id"> 
                        <div class="mb-3">
                            <label class="form-label">Full Name <span class="text text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" >
                            @error('name','jobApplyAddBag')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address <span class="text text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" >
                            @error('email','jobApplyAddBag')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">phone number <span class="text text-danger">*</span></label>
                            <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" >
                            @error('phone_number','jobApplyAddBag')
                            <div class="alert alert-danger">{{$message}}</div>
                            @endpermission
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Resume (PDF) <span class="text text-danger">*</span></label>
                            <input type="file" name="resume" class="form-control @error('resume') is-invalid @enderror" >
                            @error('resume','jobApplyAddBag')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Education <span class="text-danger"> *</span></label>
                            <select class="select form-control @error('education') is-invalid @enderror" name="education">
                                <option value="">Select</option>
                                <option value="Bachelore Degree">Bachelore Degree</option>
                                <option value="Master Degree">Master Degree</option>
                                <option value="others">Others</option>
                            </select> 
                            @error('education','jobApplyAddBag')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">current salary <span class="text text-danger">*</span></label>
                            <input type="text" name="current_salary" class="form-control @error('current_salary') is-invalid @enderror">
                            @error('current_salary','jobApplyAddBag')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">expected salary <span class="text text-danger">*</span></label>
                            <input type="text" name="expected_salary" class="form-control @error('expected_salary') is-invalid @enderror">
                            @error('expected_salary','jobApplyAddBag')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notice period  <span class="text text-danger">*</span></label>
                        
                            <select class="select form-control @error('notice_period') is-invalid @enderror" name="notice_period">
                                <option value="">Select</option>
                                <option value="20 days">20 days</option>
                                <option value="30 days">30 days</option>
                                <option value="60 days">60 days</option>
                                <option value="90+ days">90+ days</option>
                            </select> 
                            @error('notice_period','jobApplyAddBag')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">work experience  <span class="text text-danger">*</span></label>
                            <input type="number" min="0" max="25" name="work_experience" class="form-control @error('work_experience') is-invalid @enderror" placeholder="in years ">
                            @error('work_experience','jobApplyAddBag')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-md" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-md ms-1" id="jobApplyButton">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /applyjob modal -->

  
        
</div>

    <div class="container-fluid">
                <div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
                    <p class="mb-0">2014 - 2026 &copy; SmartHR.</p>
                    <p>Designed &amp; Developed By <a href="javascript:void(0);" class="text-primary">Dreams</a></p>
                </div>

    </div>
</body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function() {
    $(document).on('click', '.clickit', function() {
        var id = $(this).attr('data-id'); 
        console.log("clicked id: " + id);
        $('#job_id').val(id);
    });
});
</script>

@if($errors->hasBag('jobApplyAddBag'))
<script>
document.addEventListener('DOMContentLoaded',function(){
    const modalElement = document.getElementById('apply_modal');
    if(modalElement){
        const modalInstance = new bootstrap.Modal(modalElement);
        modalInstance.show();
    }
})
</script>
@endif

<script>
    //modal submit oru click kazhinathum disabled aavan
    $(document).ready(function(){
        $('#jobApplyButton').click(function(e){
         $(this).prop('disabled', true);
        $(this).closest('form').submit();
        })
    })
</script>
































<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>

<!-- Bootstrap Core JS -->
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

<!-- Feather Icon JS -->
<script src="{{ asset('assets/js/feather.min.js') }}"></script>

<!-- Slimscroll JS -->
<script src="{{ asset('assets/js/jquery.slimscroll.min.js') }}"></script>

<!-- Chart JS -->
<script src="{{ asset('assets/plugins/apexchart/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets/plugins/apexchart/chart-data.js') }}"></script>

<script src="{{ asset('assets/plugins/chartjs/chart.min.js') }}"></script>
<script src="{{ asset('assets/plugins/chartjs/chart-data.js') }}"></script>

<!-- Datetimepicker JS -->
<script src="{{ asset('assets/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap-datetimepicker.min.js') }}"></script>

<!-- Daterangepikcer JS -->
<script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}"></script>

<!-- Summernote JS -->
<script src="{{ asset('assets/plugins/summernote/summernote-lite.min.js') }}"></script>

<!-- Bootstrap Tagsinput JS -->
<script src="{{ asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') }}"></script>

<!-- Select2 JS -->
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>

<!-- Color Picker JS -->
<script src="{{ asset('assets/plugins/@simonwep/pickr/pickr.es5.min.js') }}"></script>

<!-- Custom JS -->
<script src="{{ asset('assets/js/todo.js') }}"></script>

<!-- Datatable JS -->
<script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/dataTables.bootstrap5.min.js') }}"></script>

<!-- Main Script JS -->
<script src="{{ asset('assets/js/script.js') }}"></script>

<!-- for ckeditor summernote -->
    <!-- Summernote JS -->
    <script src="{{asset('assets/plugins/summernote/summernote-lite.min.js') }}"></script>
      <!-- Drag Card -->
    <script src="{{asset('assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{asset('assets/js/jquery.ui.touch-punch.min.js')}} ">

    </script>
    <script src="{{asset('assets/js/kanban.js')}} "></script>

<!-- 3. Your custom code -->

</html>



