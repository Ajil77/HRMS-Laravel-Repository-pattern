  @extends('layouts/links')
<body class="bg-white">
    <div id="global-loader" style="display: none;">
        <div class="page-loader"></div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">


        <div class="container-fuild">
            <div class="w-100 overflow-hidden position-relative flex-wrap d-block vh-100">
                <div class="row">
                <div class="col-lg-5">
                        <div class="login-background position-relative d-lg-flex align-items-center justify-content-center d-none flex-wrap vh-100">
                            <div class="bg-overlay-img">
                                <img src="{{asset('assets/img/bg/bg-01.png')}}" class="bg-1" alt="Img">
                                <img src="{{asset('assets/img/bg/bg-02.png')}}" class="bg-2" alt="Img">
                                <img src="{{asset('assets/img/bg/bg-03.png')}}" class="bg-3" alt="Img">
                            </div>
                            <div class="authentication-card w-100">
                                <div class="authen-overlay-item border w-100">
                                    <h1 class="text-white fs-40 fw-bold">Empowering people <br> through seamless HR <br> management.</h1>
                                    <div class="my-4 mx-auto authen-overlay-img">
                                        <img src="{{asset('assets/img/bg/authentication-bg-01.png')}}" alt="Img">
                                    </div>
                                    <div>
                                        <p class="text-white fs-20 fw-semibold text-center">Efficiently manage your workforce, streamline <br> operations effortlessly.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    


                    <div class="col-lg-7 col-md-12 col-sm-12">
                        <div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap">
                            <div class="col-md-7 mx-auto vh-100">
                                  @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                        <i class="ti ti-circle-check me-2"></i> {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                @if(session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                        <i class="ti ti-alert-circle me-2"></i> {{ session('error') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif
                                <form action="{{route('email.check')}}" class="vh-100" method="post">
                                    @csrf
                                    <div class="vh-100 d-flex flex-column justify-content-between p-4 pb-0">
                                        <div class=" mx-auto mb-5 text-center">
                                            <img src="{{asset('assets/img/logo.svg')}}" class="img-fluid" alt="Logo">
                                        </div>
                                        <div class="">
                                            <div class="text-center mb-3">
                                                <h2 class="mb-2">Forgot Password</h2>
                                                <p class="mb-0">Please enter your email to get reset link</p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email Address</label>
                                                <div class="input-group">
                                                    <input type="email" value="" class="form-control border-end-0 @error('email') is-invalid @enderror" name="email">
                                                    @error('email')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                    <span class="input-group-text border-start-0">
														<i class="ti ti-mail"></i>
													</span>
                                                </div>
                                            </div>
                                         
                                           
                                            <div class="mb-3">
                                                <button type="submit" class="btn btn-primary w-100" id="LinkSendButton">Send Link </button>
                                            </div>
                                           
                                            
                                            
                                        </div>
                                        <div class="mt-5 pb-4 text-center">
                                            <p class="mb-0 text-gray-9">Copyright &copy; 2024 - Smarthr</p>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->
</body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        $('#LinkSendButton').click(function(){
            $(this).prop('disabled',true);
            $(this).closest('form').submit();
        })
    })
</script>

