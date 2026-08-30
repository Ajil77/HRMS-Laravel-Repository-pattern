@extends('layouts/master')

@section('title', ' Employee-Management')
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
                        <h2 class="mb-1">Employee</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="index.html"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Employee
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Employee List</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                    @canany(['employee_create','employee_all'])
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_employee" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Employee</a>
                        </div>
                     @endcanany
                        <div class="head-icons ms-2">
                            <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
								<i class="ti ti-chevrons-up"></i>
							</a>
                        </div>
                    </div>
                </div>
                <!-- /Breadcrumb -->
               @canany(['employee_read','employee_all'])
                <div class="row">

                    <!-- Total Plans -->
                  
                    <div class="col-lg-4 col-md-6 d-flex">
                        <div class="card flex-fill">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center overflow-hidden">
                                    <div>
                                        <span class="avatar avatar-lg bg-dark rounded-circle"><i class="ti ti-users"></i></span>
                                    </div>
                                    <div class="ms-2 overflow-hidden">
                                        <p class="fs-12 fw-medium mb-1 text-truncate">Total Employee</p>
                                        <h4>{{$totalEmployeeCount}}</h4>
                                    </div>
                                </div>
                                <div>
                                  
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Total Plans -->

                    <!-- Total Plans -->
                    <div class="col-lg-4 col-md-6 d-flex">
                        <div class="card flex-fill">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center overflow-hidden">
                                    <div>
                                        <span class="avatar avatar-lg bg-success rounded-circle"><i class="ti ti-user-share"></i></span>
                                    </div>
                                    <div class="ms-2 overflow-hidden">
                                        <p class="fs-12 fw-medium mb-1 text-truncate">Active Employee Count</p>
                                        <h4>{{$activeEmployeeCount}}</h4>
                                    </div>
                                </div>
                                <div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Total Plans -->

                    <!-- Inactive Plans -->
                    <div class="col-lg-4 col-md-6 d-flex">
                        <div class="card flex-fill">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center overflow-hidden">
                                    <div>
                                        <span class="avatar avatar-lg bg-danger rounded-circle"><i class="ti ti-user-pause"></i></span>
                                    </div>
                                    <div class="ms-2 overflow-hidden">
                                        <p class="fs-12 fw-medium mb-1 text-truncate">InActive Employee Count</p>
                                        <h4>{{$inActiveEmployeeCount}}</h4>
                                    </div>
                                </div>
                                <div>
                            
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Inactive Companies -->

               

                </div>
                @endcanany

                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                        <h5>Plan List</h5>
                        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                            <div class="me-3">
                                <div class="input-icon-end position-relative">
                                    <input type="text" class="form-control date-range bookingrange" placeholder="dd/mm/yyyy - dd/mm/yyyy">
                                    <span class="input-icon-addon">
										<i class="ti ti-chevron-down"></i>
									</span>
                                </div>
                            </div>
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
									Sort By : Last 7 Days
								</a>
                                <ul class="dropdown-menu  dropdown-menu-end p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Ascending</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                      <div class="custom-datatable-filter table-responsive">
                   @canany(['employee_export','employee_all'])
                            <button onclick="exportTable()" class="btn btn-primary mt-1 ms-1">Export Excel</button>
                            <!-- <button onclick="exportPDF()" class="btn btn-primary mt-1">Export Pdf</button> -->
                   @endcanany
                    
                     @canany(['employee_read','employee_all'])
                        <table class="table datatable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="no-sort">
                                                <div class="form-check form-check-md">
                                                    <input class="form-check-input" type="checkbox" id="select-all">
                                                </div>
                                            </th>
                                            <th>Serial Number</th>
                                            <th>Name</th> 
                                            <th>User Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Role</th>
                                            
                                            <th>Designation</th>
                                            <th>Joining Date</th>
                                            
                                            <th>Status</th>
                                           
                                            <th>
                                                 @canany(['employee_write','employee_delete','employee_all'])
                                                Action
                                                  @endcanany
                                            </th>
                                      
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($employees as $emp)
                                        <tr>
                                            
                                            <td>
                                                <div class="form-check form-check-md">
                                                    <input class="form-check-input" type="checkbox">
                                                </div>
                                            </td>
                                            <td>{{$loop->iteration}}</td>

                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar avatar-md" data-bs-toggle="modal" data-bs-target="#view_details">
                                                <img src="{{ asset('storage/' . ($emp->profile?->avatar ?? 'assets/img/users/user-32.jpg')) }}" 
                                                        class="img-fluid rounded-circle" alt="img">
                                                </a>
                                                <div class="ms-2">
                                                    <p class="text-dark mb-0">
                                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#view_details">
                                                            {{ $emp->name }} 
                                                        </a>
                                                    </p>
                                                    <span class="fs-12">{{ $emp->departments->first()?->department_name ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                            <td>{{ $emp->profile?->user_name ?? 'N/A'}}</td>
                                        <td><a href="mailto:{{ $emp->email }}">{{ $emp->email ?? 'N/A' }}</a></td>
                                        <td>{{ $emp->profile?->phone_number ?? 'N/A'  }}</td>

                                    <td>
                                            @foreach($emp->roles as $role)
                                                <p> {{ $role->name ?? 'N/A' }}</p>
                                            @endforeach
                                        </td>
                                        
                                                <td>{{ $emp->designations->first()?->designation_name ?? 'N/A' }}</td>

                                    
                                    <td>
                                            {{ $emp->profile?->joining_date 
                                                ?? 'N/A' 
                                            }}
                                        </td>


                                            
                                        <td>
                                        
                                            <span class="badge {{ ($emp->profile?->status->value ?? $dept->status) == 'active' ? 'badge-success' : 'badge-danger' }} d-inline-flex align-items-center badge-xs">
                                                <i class="ti ti-point-filled me-1"></i>
                                                {{ $emp->profile?->status->value ?? $emp->status }}
                                            </span>
                                        </td>
                                        
                                        
                                            <td>
                                                <div class="action-icon d-inline-flex">
                                                @canany(['employee_write','employee_all'])
                                                    <a href="#" class="me-2 edit-btn" data-bs-toggle="modal" data-bs-target="#edit_employee" 
                                                    data-id="{{$emp->id}}"
                                                    data-name="{{$emp->name}}"
                                                    data-email="{{$emp->email}}"
                                                    data-username="{{$emp->profile?->user_name}}"
                                                    data-phone="{{$emp->profile?->phone_number}}"
                                                    data-joining="{{$emp->profile?->joining_date}}"
                                                    data-birth="{{$emp->profile?->birth_date}}"
                                                    data-status="{{$emp->profile?->status}}"
                                                    data-dept="{{ $emp->departments->first()?->id ?? '' }}"
                                                    data-desig="{{ $emp->designations->first()?->id ?? '' }}"
                                                    data-role="{{ $emp->roles->first()?->id ?? '' }}"
                                                    data-about="{{ $emp->profile?->about }}"

                                                    data-permissions="{{ json_encode($emp->permissions->pluck('id')) }}">
                                                    <i class="ti ti-edit"></i>
                                                    </a>
                                                @endcanany
                                                @canany(['employee_delete','employee_all'])
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal" data-bs-backdrop="true" data-id="{{$emp->id}}">
                                                    <i class="ti ti-trash"></i>
                                                </a>
                                               @endcanany
                                                
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                  
                        </table>
</div>  @endcanany

                    </div>
        </div>



</div>
<!-- employee Create -->
<div class="modal fade" id="add_employee" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
       <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <h4 class="modal-title">Add New Employee</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{route('employees.store')}}" method="post"   enctype="multipart/form-data">
                @csrf 

                <!-- Tabs -->
                <ul class="nav nav-underline px-3 pt-3" id="employeeTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="basic-tab" data-bs-toggle="tab"
                                data-bs-target="#basic-info" type="button">
                            Basic
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="permission-tab" data-bs-toggle="tab"
                                data-bs-target="#permissions" type="button">
                            Permissions
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">

                    <!-- BASIC TAB -->
                    <div class="tab-pane fade show active" id="basic-info">

                        <div class="modal-body pb-0 ">
                          
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                                <div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                                    <i class="ti ti-photo text-gray-2 fs-16"></i>
                                                </div>
                                                <div class="profile-upload">
                                                    <div class="mb-2">
                                                        <h6 class="mb-1">Upload Profile Image</h6>
                                                        <p class="fs-12">Image should be below 4 mb</p>
                                                    </div>
                                                    <div class="profile-uploader d-flex align-items-center">
                                                        <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                            Upload
                                                            <input type="file" class="form-control image-sign" multiple="" name="avatar">
                                                        </div>
                                                        <a href="javascript:void(0);" class="btn btn-light btn-sm">Cancel</a>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">Employee Name <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name">
                                                @error('name','employeepostBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">User_Name</label>
                                                <input type="text" class="form-control @error('user_name') is-invalid @enderror" name="user_name">
                                                @error('user_name','employeepostBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Joining Date <span class="text-danger"> *</span></label>
                                                <div class="input-icon-end position-relative">
                                                    <input type="date" class="form-control  @error('joining_date') is-invalid @enderror " placeholder="dd/mm/yyyy" name="joining_date">
                                                    @error('joining_date','employeepostBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                   @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Birth Date <span class="text-danger"> *</span></label>
                                                <div class="input-icon-end position-relative">
                                                    <input type="date" class="form-control  @error('birth_date') is-invalid @enderror " placeholder="dd/mm/yyyy" name="birth_date">
                                                    @error('birth_date','employeepostBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                   @enderror
                                                </div>
                                            </div>
                                        </div>
                                      
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Email <span class="text-danger"> *</span></label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email">
                                                @error('email','employeepostBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 ">
                                                <label class="form-label">Password <span class="text-danger"> *</span></label>
                                                <div class="pass-group">
                                                    <input type="password" class="pass-input form-control  @error('password') is-invalid @enderror" name="password">
                                                    @error('password','employeepostBag')
                                                       <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                    <span class="ti toggle-password ti-eye-off"></span>
                                                </div>
                                            </div>
                                        </div>
        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Phone Number </label>
                                                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" name="phone_number">
                                                  @error('phone_number','employeepostBag')
                                                       <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                            </div>
                                        </div>
        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                                <select class="select form-control @error('department') is-invalid @enderror department-select"  name="department">
                                                    <option value="">Select Department</option>
                                                    @foreach($departments as $dept)
                                                        <option value="{{ $dept->id }}" data-id="{{ $dept->id }}">{{ $dept->department_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('department','employeepostBag')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Designation <span class="text-danger">*</span></label>
                                              <select class="select form-control @error('designation') is-invalid @enderror designation-select" name="designation">
                                                    <option value="">Select Designation</option>
                                                </select>
                                                @error('departments','employeepostBag')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                           </div>
                                        </div>
                                         <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                                <select class="select form-control @error('role') is-invalid @enderror" name="role">
														<option>Select</option>
                                                        @foreach($roles as $role)
														<option value="{{$role->id}}">{{$role->name}}</option>
                                                        @endforeach
													</select>
                                                @error('role','employeepostBag')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                         <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="select form-control @error('status') is-invalid @enderror" name="status" >
											<option>Select</option>
											 @foreach(App\Enum\StatusData::cases() as $status)
                                    <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                    @endforeach
										</select>
                                        @error('status','employeepostBag')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">About <span class="text-danger"> *</span></label>
                                                <textarea class="form-control @error('about') is-invalid @enderror" rows="3" name="about"></textarea>
                                                @error('about','employeepostBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                        <!-- Footer -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="button" class="btn btn-primary" id="nextBtn">
                                Next
                            </button>
                        </div>
                    </div>

                    <!-- PERMISSIONS TAB -->
                    <div class="tab-pane fade" id="permissions">

                        <div class="modal-body">
                                    
                                  
                                    <div class="table-responsive border rounded">
                                        <table class="table">
                                            <tbody>
                                            
                                               @foreach($permissions->groupBy(fn($item) => explode('_', $item->name)[0]) as $module => $group)
                                                    @php
                                                        $master = $group->firstWhere('name', $module . '_all');
                                                        $actions = $group->where('name', '!=', $module . '_all');
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            <div class="form-check form-switch me-2">
                                                                <label class="form-check-label mt-0">
                                                                    <input class="form-check-input me-2 module-toggle" 
                                                                        type="checkbox" 
                                                                        name="permissions[]" 
                                                                        value="{{ $master->id ?? '' }}" 
                                                                        role="switch"> 
                                                                    
                                                                    <strong>{{ $master ? $master->display_name : ucfirst($module) }}</strong>
                                                                </label>
                                                            </div>
                                                        </td>

                                                        @foreach($actions as $permission)
                                                            <td>
                                                                <div class="form-check d-flex align-items-center">
                                                                    <label class="form-check-label mt-0">
                                                                        <input class="form-check-input action-checkbox" 
                                                                            type="checkbox" 
                                                                            name="permissions[]" 
                                                                            value="{{ $permission->id }}"> 
                                                                        {{ $permission->display_name }}
                                                                    </label>
                                                                </div>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                          
                        <!-- Footer -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" id="backBtn">
                                Back
                            </button>
                            <button type="submit" class="btn btn-primary" id="createEmployee">
                                Save
                            </button>
                        </div>
                 

                    </div>

                </div>
            </form>

        </div>
    </div>
</div>
<!-- /employee create -->
<!-- Edit Employee -->
<div class="modal fade" id="edit_employee" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Edit Employee</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{route('employees.update','$employee->id')}}" method="post" enctype="multipart/form-data" id="editEmployeeForm">
                @csrf
                @method('put')

                <!-- Tabs -->
                  <input type="hidden" name="employee_id" id="edit_id">
                <ul class="nav nav-underline px-3 pt-3" id="editEmployeeTab">
                    <li class="nav-item">
                        <button class="nav-link active" id="edit-basic-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#edit-basic-info"
                                type="button">
                            Basic
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="edit-permission-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#edit-permissions"
                                type="button">
                            Permissions
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">

                    <!-- BASIC TAB -->
                    <div class="tab-pane fade show active" id="edit-basic-info">
                         <div class="modal-body pb-0 ">
                          
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                                <div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                                    <i class="ti ti-photo text-gray-2 fs-16"></i>
                                                </div>
                                                <div class="profile-upload">
                                                    <div class="mb-2">
                                                        <h6 class="mb-1">Upload Profile Image</h6>
                                                        <p class="fs-12">Image should be below 4 mb</p>
                                                    </div>
                                                    <div class="profile-uploader d-flex align-items-center">
                                                        <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                            Upload
                                                            <input type="file" class="form-control image-sign @error('avatar') is-invalid @enderror " multiple="" name="avatar">
                                                        </div>
                                                        @error('avatar','employeeEditBag')
                                                        <div class="alert alert-success">{{$message}}</div>
                                                        @enderror
                                                          <a href="javascript:void(0);" class="btn btn-light btn-sm">Cancel</a>
                                                        @if(!empty($employee->profile->avatar))
                                                                <p class="mt-2 mb-1">Current:</p>
                                                                <img src="{{ asset('storage/'.$employee->profile->avatar) }}" width="50" class="img-thumbnail">                                                 
                                                        @endif
                                  
                                                      

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">Employee Name <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{old('name')}}">
                                                @error('name','employeeEditBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">User_Name</label>
                                                <input type="text" class="form-control  @error('user_name') is-invalid @enderror" name="user_name" value="{{old('user_name')}}">
                                                @error('user_name','employeeEditBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Joining Date <span class="text-danger"> *</span></label>
                                                <div class="input-icon-end position-relative">
                                                    <input type="date" class="form-control @error('joining_date') is-invalid @enderror " placeholder="dd/mm/yyyy" name="joining_date" value="{{old('joining_date')}}">
                                                    @error('joining_date','employeeEditBag')
                                                      <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Birth Date <span class="text-danger"> *</span></label>
                                                <div class="input-icon-end position-relative">
                                                    <input type="date" class="form-control @error('birth_date') is-invalid @enderror " placeholder="dd/mm/yyyy" name="birth_date" value="{{old('birth_date')}}">
                                                    @error('birth_date','employeeEditBag')
                                                      <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Email <span class="text-danger"> *</span></label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{old('email')}}">
                                                  @error('email','employeeEditBag')
                                                      <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 ">
                                                <label class="form-label">Password <span class="text-danger"> *</span></label>
                                                <div class="pass-group">
                                                    <input type="password" class="pass-input form-control  @error('password') is-invalid @enderror" name="password" value="{{old('password')}}">
                                                    @error('password','employeeEditBag')
                                                      <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                    <span class="ti toggle-password ti-eye-off"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Phone Number <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control  @error('phone_number') is-invalid @enderror" name="phone_number" value="{{old('phone_number')}}">
                                                 @error('phone_number','employeeEditBag')
                                                      <div class="alert alert-danger">{{ $message }}</div>
                                                 @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Department</label>
                                                <select class="select @error('department') is-invalid @enderror department-select" name="department"  value="{{old('department')}}">
                                                    <option value="">Select Department</option>
                                                    @foreach($departments as $dept)
                                                        <option value="{{ $dept->id }}" data-id="{{ $dept->id }}">{{ $dept->department_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('department','employeeEditBag')
                                                <div class="alert alert-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Designation</label>
                                              <select class="select @error('designation') is-invalid @enderror designation-select" name="designation"  value="{{old('designation')}}">
                                                    <option value="">Select Designation</option>
                                                </select>
                                                @error('designation','employeeEditBag')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                           </div>
                                        </div>
                                         <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Role</label>
                                                <select class="select @error('role') is-invalid @enderror" name="role" value="{{old('role')}}">
                                                    <option>Select</option>
                                                    @foreach($roles as $role)
                                                    <option value="{{$role->id}}">{{$role->name}}</option>
                                                    @endforeach
												</select>
                                                    @error('role','employeeEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                            </div>
                                        </div>
                                    <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="select @error('status') is-invalid @enderror" name="status" id="edit_status" value="{{old('status')}}">
											<option>Select</option>
											 @foreach(App\Enum\StatusData::cases() as $status)
                                    <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                    @endforeach
										</select>
                                        @error('status','employeeEditBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">About <span class="text-danger"> *</span></label>
                                                <textarea class="form-control @error('about') is-invalid @enderror" rows="3" name="about" id="abt" value="{{old('about')}}"></textarea>
                                                 @error('about','employeeEditBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <!-- Footer -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="button" class="btn btn-primary" id="editNextBtn">
                                Next
                            </button>
                        </div>
                    </div>

                    <!-- PERMISSIONS TAB -->
                    <div class="tab-pane fade" id="edit-permissions">
                         <div class="modal-body">
                                   
                                  <div class="table-responsive border rounded">
                                        <table class="table">
                                            <tbody>
                                            
                                               @foreach($permissions->groupBy(fn($item) => explode('_', $item->name)[0]) as $module => $group)
                                                    @php
                                                        $master = $group->firstWhere('name', $module . '_all');
                                                        $actions = $group->where('name', '!=', $module . '_all');
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            <div class="form-check form-switch me-2">
                                                                <label class="form-check-label mt-0">
                                                                    <input class="form-check-input me-2 module-toggle" 
                                                                        type="checkbox" 
                                                                        name="permissions[]" 
                                                                        value="{{ $master->id ?? '' }}" 
                                                                        role="switch"> 
                                                                    
                                                                    <strong>{{ $master ? $master->display_name : ucfirst($module) }}</strong>
                                                                </label>
                                                            </div>
                                                        </td>

                                                        @foreach($actions as $permission)
                                                            <td>
                                                                <div class="form-check d-flex align-items-center">
                                                                    <label class="form-check-label mt-0">
                                                                        <input class="form-check-input action-checkbox" 
                                                                            type="checkbox" 
                                                                            name="permissions[]" 
                                                                            value="{{ $permission->id }}"> 
                                                                        {{ $permission->display_name }}
                                                                    </label>
                                                                </div>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                          
                        <!-- Footer -->

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" id="editBackBtn">
                                Back
                            </button>
                            <button type="submit" class="btn btn-primary" id="updateEmployee">
                                Update
                            </button>
                        </div>
                    </div>

                </div>
            </form>

        </div>
    </div>
</div>
</div>
        <!-- /Edit Employee -->


        <!-- Delete Modal -->
      
          <div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered">
        
        <form action="{{route('employees.destroy','$employee->id')}}" method="POST" id="delemp">
            @csrf 
            @method('DELETE')
            
            <div class="modal-content">
                <div class="modal-body text-center">
                    <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                        <i class="ti ti-trash-x fs-36"></i>
                    </span>
                    <h4 class="mb-1">Confirm Delete</h4>
                    <p class="mb-3">You want to delete this item? This action cannot be undone.</p>
                    
                    <div class="d-flex justify-content-center">
                        <!-- Make sure the cancel button has type="button" so it does not submit -->
                        <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                        
                        <!-- Make sure this is an actual submit button -->
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </div>
                </div>
            </div>
        </form> 
            </div>
        </div>
        <!-- Delete Modal -->
      
        <!-- /Delete Modal -->
    </div>
<script>

/* EDIT MODAL */
document.getElementById('editNextBtn')?.addEventListener('click', function () {
    new bootstrap.Tab(document.getElementById('edit-permission-tab')).show();
});
document.getElementById('editBackBtn')?.addEventListener('click', function () {
    new bootstrap.Tab(document.getElementById('edit-basic-tab')).show();
});
</script>
<script>
document.getElementById('nextBtn').addEventListener('click', function () {
    let tab = new bootstrap.Tab(document.querySelector('#permission-tab'));
    tab.show();
});
document.getElementById('backBtn').addEventListener('click', function () {
    let tab = new bootstrap.Tab(document.querySelector('#basic-tab'));
    tab.show();
});
</script>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- for create form dept based desg -->
   
<!-- for udpate -->
<script>
$(document).on('click', '.edit-btn', function() {
 
    const id       = $(this).data('id');
    const name     = $(this).data('name');
    const email    = $(this).data('email');
    const username = $(this).data('username');
    const phone    = $(this).data('phone');
    const joining  = $(this).data('joining');
    const birth    = $(this).data('birth');
    const status   = $(this).data('status');
    const dept     = $(this).data('dept');
    const desig    = $(this).data('desig');
    const role     = $(this).data('role');
    const about    = $(this).data('about');
    $('#edit_employee input[name="permissions[]"]').prop('checked', false);
    var permissions = $(this).data('permissions'); 
    if (Array.isArray(permissions)) {
        permissions.forEach(function(id) {
            $('#edit_employee input[name="permissions[]"][value="' + id + '"]').prop('checked', true);
        });
    }

     $('#editEmployeeForm').attr('action', 'employees/' + id);
    $('#edit_id').val(id);
    $('input[name="name"]').val(name);
    $('input[name="email"]').val(email);
    $('input[name="user_name"]').val(username);
    $('input[name="phone_number"]').val(phone);
    $('input[name="joining_date"]').val(joining);
    $('input[name="birth_date"]').val(birth);
    $('#abt').val(about);
    
  $('.department-select').val(dept).trigger('change');
    $('#edit_status').val(status).trigger('change');
    $('select[name="role"]').val(role).trigger('change');
     if (dept) {
        var requestUrl = 'designations/' + dept;
        $.ajax({
            url: requestUrl,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                var designationSelect = $('.designation-select');
                designationSelect.html('<option value="">Select Designation</option>');
                
                $.each(data, function(index, item) {
                    designationSelect.append(
                        $('<option></option>').val(item.id).text(item.designation_name)
                    );
                });

                // 3. Set the OLD designation value AFTER options are loaded
                designationSelect.val(desig).trigger('change');
            }
        });
    }
});


</script>

<!-- delete employee -->
<script>
$(document).ready(function(){
    $('#delete_modal').on('show.bs.modal',function(event){
        const button = $(event.relatedTarget);
        const id =button.data('id');
        const $form = $('#delemp');
        $form.attr('action', `/employees/${id}`)
        $('#de_id').val(id);
    });

});
</script>
<script>

       $(document).ready(function(){
       $('#createEmployee').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });

</script>
<script>

       $(document).ready(function(){
       $('#updateEmployee').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });

</script>
<script>

    //excel export
function exportTable() {
    let table = document.querySelector('.datatable').outerHTML;
    let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(table);
    let a = document.createElement('a');
    a.href = url;
    a.download = 'designations.xls';
    a.click();
}
</script>

  <script>
///toggle button um checkbox um tammil untick and tick cheyan vendi 
$(document).ready(function() {

    $('.module-toggle').on('click', function() {
        $(this).closest('tr').find('.action-checkbox').prop('checked', false);
    });
    $('.action-checkbox').on('click',function(){
        $(this).closest('tr').find('.module-toggle').prop('checked',false);
    })
});

  </script>


<script>
$(document).ready(function() {
 
    $('.department-select').on('change', function() {
        var deptId = $(this).val(); 
        var designationSelect = $('.designation-select');

        designationSelect.html('<option value="">Select Designation</option>');

        if (deptId) {
            // Use an absolute path or relative to current module prefix
            var requestUrl = 'designations/' + deptId; 

            $.ajax({
                url: requestUrl,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $.each(data, function(index, item) {
                        designationSelect.append(
                            $('<option></option>').val(item.id).text(item.designation_name)
                        );
                    });
                    if (designationSelect.hasClass('select2-hidden-accessible')) {
                        designationSelect.trigger('change');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error: ", xhr.responseText);
                }
            });
        }
    });
});


</script>

 @if ($errors->hasBag('employeepostBag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('add_employee');
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
 @endif




@endsection