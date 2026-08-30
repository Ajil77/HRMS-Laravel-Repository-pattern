@extends('layouts/master')

@section('title', ' Edit-Profile')
<link rel="icon" href="assets/img/favicon.png" type="image/x-icon">
@section('content')
<div class="content">
   
 @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="ti ti-x"></i></button>
    </div>
   @endif

 <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Profile</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#"><i class="ti ti-smart-home"></i></a></li>
                    <li class="breadcrumb-item">Pages</li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>
        </div>
        <div class="head-icons ms-2">
            <a href="javascript:void(0);" class="btn btn-outline-light" data-bs-toggle="tooltip" id="collapse-header">
                <i class="ti ti-chevrons-up"></i>
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('profiles.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Profile Header & Avatar -->
                <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                    <div class="position-relative me-4">
                        <div class="avatar avatar-xxl">
                            <img src="{{ $user->profile->avatar ? asset('storage/'.$user->profile->avatar) : asset('assets/img/default.png') }}" 
                                class="rounded-circle border border-3 border-primary p-1" width="120" height="120" style="object-fit: cover;">
                        </div>
                        <div class="profile-upload position-absolute bottom-0 end-0">
                            <label class="drag-upload-btn btn btn-sm btn-primary rounded-circle p-2 shadow">
                                <i class="ti ti-camera"></i>
                                <input type="file" class="d-none" name="avatar">
                            </label>
                        </div>
                    </div>
                    <div>
                        <h4 class="mb-1">{{ $user->name }}</h4>
                        <p class="text-muted mb-0"><i class="ti ti-mail me-1"></i>{{ $user->email }}</p>
                    </div>
                </div>

                <div class="row g-3">
                    <!-- Personal Information Section -->
                    <div class="col-12 mt-0">
                        <h5 class="mb-3 text-primary"><i class="ti ti-user-circle me-2"></i>Personal Information</h5>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Employee Name</label>
                        <input type="text" class="form-control bg-light-gray @error('name') is-invalid @enderror" name="name" value="{{ $user->name }}">
                        @error('name')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">User Name</label>
                        <input type="text" class="form-control @error('user_name') is-invalid @enderror" name="user_name" value="{{ $user->profile->user_name }}">
                        @error('user_name')
                        <div class="alert alert-sucess">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Phone number</label>
                        <input type="text" class="form-control @error('phone_number') is-invalid @enderror" name="phone_number" value="{{ $user->profile->phone_number }}">
                        @error('phone_number')
                        <div class="alert alert-sucess">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Joining Date</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-calendar-event"></i></span>
                            <input type="date" class="form-control bg-light" name="joining_date" value="{{ $user->profile->joining_date }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Birth Date</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-calendar-event"></i></span>
                            <input type="date" class="form-control bg-light @error('birth_date') is-invalid @enderror" name="birth_date" value="{{ $user->profile->birth_date }}" >
                            @error('birth_date')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror

                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti ti-lock"></i></span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Leave blank to keep current">
                            @error('password')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                     <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                          <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{$user->email}}">
                           @error('email')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                     </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">About</label>
                        <textarea class="form-control" rows="3" name="about" id="abt">{{ old('about', $user->profile->about) }}</textarea>
                    </div>

                    <!-- Organizational Details Section -->
                    <div class="col-12 mt-5">
                        <h5 class="mb-3 text-primary"><i class="ti ti-hierarchy-2 me-2"></i>Organizational Details</h5>
                        <div class="bg-light rounded p-3">
                            <div class="row">
                                <!-- Departments -->
                                <div class="col-md-4 border-end border-md-end-0">
                                    <label class="form-label d-block text-muted small text-uppercase fw-bold">Departments</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @forelse($user->departments as $dept)
                                            <span class="badge bg-white text-dark border shadow-sm px-3 py-2"><i class="ti ti-building me-1"></i>{{ $dept->department_name }}</span>
                                        @empty
                                            <span class="text-muted small">No Department Assigned</span>
                                        @endforelse
                                    </div>
                                </div>
                                <!-- Designations -->
                                <div class="col-md-4 border-end border-md-end-0">
                                    <label class="form-label d-block text-muted small text-uppercase fw-bold">Designations</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @forelse($user->designations as $desig)
                                            <span class="badge bg-white text-primary border shadow-sm px-3 py-2"><i class="ti ti-briefcase me-1"></i>{{ $desig->designation_name }}</span>
                                        @empty
                                            <span class="text-muted small">No Designation Assigned</span>
                                        @endforelse
                                    </div>
                                </div>
                                <!-- Roles -->
                                <div class="col-md-4">
                                    <label class="form-label d-block text-muted small text-uppercase fw-bold"> Role</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @forelse($user->roles as $role)
                                            <span class="badge bg-dark text-white shadow-sm px-3 py-2"><i class="ti ti-shield-check me-1"></i>{{ $role->name }}</span>
                                        @empty
                                            <span class="text-muted small">No Role Assigned</span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Permissions Gallery -->
                    <div class="col-12 mt-4">
                        <h5 class="mb-3 text-primary"><i class="ti ti-lock-access me-2"></i>Your Permissions</h5>
                        <div class="card bg-gray-50 border-dashed">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2">
                                   @foreach($user->permissions as $permission)

                                        <span class="badge badge-soft-info border-info-subtle px-3 py-2">
                                            <i class="ti ti-circle-check-filled me-1"></i> {{ $permission->description }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <button type="button" class="btn btn-outline-secondary me-2">Cancel</button>
                    <button type="submit" class="btn btn-primary px-5">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


</div>
@endsection