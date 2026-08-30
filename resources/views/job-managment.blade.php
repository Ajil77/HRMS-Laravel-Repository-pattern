@extends('layouts/master')

@section('title', ' Job-Management')
<link rel="icon" href="assets/img/favicon.png" type="image/x-icon">

@section('content')


  <div class="content">

                <!-- Breadcrumb -->
                <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Jobs</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="index.html"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Recruitment
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Jobs</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">

                        <!-- <div class="me-2 mb-2">
                            <div class="d-flex align-items-center border bg-white rounded p-1 me-2 icon-list">
                                <a href="job-list.html" class="btn btn-icon btn-sm active bg-primary text-white me-1"><i class="ti ti-list-tree"></i></a>
                                <a href="job-grid.html" class="btn btn-icon btn-sm"><i class="ti ti-layout-grid"></i></a>
                            </div>
                        </div> -->
                        <div class="me-2 mb-2">

                            <div class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
									<i class="ti ti-file-export me-1"></i>Export
								</a>
                                <ul class="dropdown-menu  dropdown-menu-end p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1"><i class="ti ti-file-type-pdf me-1"></i>Export as PDF</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1"><i class="ti ti-file-type-xls me-1"></i>Export as Excel </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_post" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Post job</a>
                        </div>
                    
                        <div class="head-icons ms-2">
                            <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
								<i class="ti ti-chevrons-up"></i>
							</a>
                        </div>
                    </div>
                </div>
                <!-- /Breadcrumb -->

                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                        <h5>Job List</h5>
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
                                        <th class="no-sort">
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox" id="select-all">
                                            </div>
                                        </th>
                                        <th>Job ID</th>
                                        <th>Job Title</th>
                                        <th>Category</th>
                                        <th>Location</th>
                                        <th>Salary Range</th>
                                        <th>expire Date</th>
                                        <th>status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @foreach($jobs as $job)
                                    <tr>
                                        <td>
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox">
                                            </div>
                                        </td>
                                        <td>{{$loop->iteration}}</td>
                                        <td>
                                            <div class="d-flex align-items-center file-name-icon">
                                                <a href="#" class="avatar avatar-md bg-light rounded">
													<img src="{{ $job->jobimage ? asset('storage/' . $job->jobimage) : asset('assets/img/bg/noimage.png') }}" 
                                                    alt="Job Image" 
                                                    class="avatar-img">

												</a>
                                                <div class="ms-2">
                                                    <h6 class="fw-medium"><a href="#">{{$job->title}}</a></h6>
                                                   
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{$job->catogery}}</td>
                                        <td>{{$job->country}}</td>
                                        <td>{{$job->minsalary}} RS to {{$job->maxsalary}} RS</td>
                                        <td>{{$job->expire_date}} </td>
                                         <td>
                                            @if($job->status === 'active')
                                                <span class="badge badge-success">{{ $job->status }}</span>
                                            @else
                                                <span class="badge badge-danger">{{ $job->status }}</span>
                                            @endif
                                        </td>

                                        <td>
                                          
                                            <div class="action-icon d-inline-flex">
                                                
                                                <a href="#" class="me-2" data-bs-toggle="modal" 
                                                data-id ="{{$job->id}}"
                                                data-image = "{{$job->jobimage}}"
                                                data-title ="{{$job->title}}"
                                                data-description="{{$job->description}}"
                                                data-catogery="{{$job->catogery}}",
                                                data-jobtype="{{$job->jobtype}}",
                                                data-joblevel="{{$job->joblevel}}",
                                                data-experience="{{$job->experience}}"
                                                data-qualification="{{$job->qualification}}"
                                                data-gender="{{$job->gender}}"
                                                data-minsalary="{{$job->minsalary}}"
                                                data-maxsalary="{{$job->maxsalary}}"
                                                data-expire="{{$job->expire_date}}"
                                                data-skills="{{$job->skills}}"
                                                data-address="{{$job->address}}"
                                                data-country="{{$job->country}}"
                                                data-state="{{$job->state}}"
                                                data-city="{{$job->city}}"
                                                data-zipcode="{{$job->zipcode}}"
                                                data-status="{{$job->status}}"
                                                data-bs-target="#edit_post">
                                                    <i class="ti ti-edit"></i></a>
                                              
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                data-id="{{$job->id}}"><i class="ti ti-trash"></i></a>
                                              
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                      
                    </div>
                  
                </div>

            </div>

 <!-- Add Post -->
        <div class="modal fade" id="add_post">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Post Job</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
                    <form action="{{route('jobportals.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="contact-grids-tab pt-0">
                                    <ul class="nav nav-underline" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#basic-info" type="button" role="tab" aria-selected="true">Basic Information</button>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="basic-info" role="tabpanel" aria-labelledby="info-tab" tabindex="0">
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
                                                                <input type="file" class="form-control image-sign" name="jobimage">
                                                            </div>
                                                            <a href="javascript:void(0);" class="btn btn-light btn-sm">Cancel</a>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Job Title <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title">
                                                    @error('title','JobAddBag')
                                                     <div class="alert alert-danger">{{ $message }}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Job Description <span class="text-danger"> *</span></label>
                                                    <textarea rows="3" class="form-control @error('description') is-invalid @enderror" name="description"></textarea>
                                                    @error('description','JobAddBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Job Category <span class="text-danger"> *</span></label>
                                                    <select class="select @error('catogery') is-invalid @enderror" name="catogery">
                                                        <option value="">Select</option>
                                                        <option value="IOS">IOS</option>
                                                        <option value="Web & Application">Web & Application</option>
                                                        <option value="Networking">Networking</option>
                                                    </select>
                                                     @error('catogery','JobAddBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Job Type <span class="text-danger"> *</span></label>
                                                    <select class="select @error('jobtype') is-invalid @enderror" name="jobtype">
                                                        <option value="">Select</option>
                                                        <option value="Full Time">Full Time</option>
                                                        <option value="Part Time">Part Time</option>
                                                    </select>
                                                        @error('jobtype','JobAddBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Job Level <span class="text-danger"> *</span></label>
                                                    <select class="select @error('joblevel') is-invalid @enderror" name="joblevel">
                                                        <option value="">Select</option>
                                                        <option value="Team Lead">Team Lead</option>
                                                        <option value="Manager">Manager</option>
														<option value="Senior">Senior</option>
														<option value="junior">junior</option>
                                                    </select>
                                                      @error('joblevel','JobAddBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Experience <span class="text-danger"> *</span></label>
                                                    <select class="select @error('experience') is-invalid @enderror" name="experience">
                                                        <option value="">Select</option>
                                                        <option value="Entry Level">Entry Level</option>
                                                        <option value="Mid Level">Mid Level</option>
                                                        <option value="Expert">Expert</option>
                                                    </select>
                                                       @error('experience','JobAddBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Qualification <span class="text-danger"> *</span></label>
                                                    <select class="select @error('qualification') is-invalid @enderror" name="qualification">
                                                        <option value="">Select</option>
                                                        <option value="Bachelore Degree">Bachelore Degree</option>
                                                        <option value="Master Degree">Master Degree</option>
                                                        <option value="others">Others</option>
                                                    </select>
                                                     @error('qualification','JobAddBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Gender <span class="text-danger"> *</span></label>
                                                    <select class="select @error('gender') is-invalid @enderror" name="gender">
                                                        <option value="">Select</option>
                                                        <option value="Male">Male</option>
                                                        <option value="female">Female</option>
                                                    </select>
                                                     @error('gender','JobAddBag')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Min. Salary <span class="text-danger"> *</span></label>
                                                   <input type="text" class="form-control @error('minsalary') is-invalid @enderror" name="minsalary">
                                                   @error('minsalary','JobAddBag')
                                                   <div class="alert alert-danger">{{$message}}</div>
                                                   @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Max. Salary <span class="text-danger"> *</span></label>
                                                     <input type="text" class="form-control @error('maxsalary') is-invalid @enderror" name="maxsalary">
                                                     @error('maxsalary','JobAddBag')
                                                     <div class="alert alert-danger">{{$message}}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3 ">
                                                    <label class="form-label">Job Expired Date <span class="text-danger"> *</span></label>
                                                    <div class="input-icon-end position-relative">
                                                        <input type="date" class="form-control @error('expire_date') is-invalid @enderror" placeholder="dd/mm/yyyy" name="expire_date">
                                                       @error('expire_date','JobAddBag')
                                                       <div class="alert alert-danger">{{$message}}</div>
                                                       @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Required Skills  <span class="text-danger"> *</span></label></label>
                                                    <input type="text" class="form-control @error('skills') is-invalid @enderror" name="skills">
                                                    @error('skills','JobAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Address <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control @error('address') is-invalid @enderror" name="address">
                                                    @error('address','JobAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Country <span class="text-danger"> *</span></label>
                                                    <select class="select @error('country') is-invalid @enderror" name="country">
														<option value="">Select</option>
														<option value="India">India</option>
														<option value="Australia">Australia</option>
													</select>
                                                    @error('country','JobAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">State <span class="text-danger"> *</span></label>
                                                    <select class="select @error('state') is-invalid @enderror" name="state">
														<option value="">Select</option>
														<option value="TamilNadu">TamilNadu</option>
														<option value="Bella Vista">Bella Vista</option>
													</select>
                                                    @error('state','JobAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">City <span class="text-danger"> *</span></label>
                                                    <select class="select @error('city') is-invalid @enderror" name="city">
														<option value="">Select</option>
														<option value="coimbatore">coimbatore</option>
														<option value="San Francisco">San Francisco</option>
													</select>
                                                    @error('city','JobAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Zip Code <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control @error('zipcode') is-invalid @enderror" name="zipcode">
                                                    @error('zipcode','JobAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                             <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Status <span class="text-danger"> *</span></label>
                                                    <select class="select @error('status') is-invalid @enderror" name="status" >
                                                        <option value="">Select</option>
                                                        @foreach(App\Enum\StatusData::cases() as $status)
                                                        <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('status','JobAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary" id="jobcreateButton">Save </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Post Job -->


<!-- edit job -->

<div class="modal fade" id="edit_post">
     <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Post Job</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
                    <form action="{{route('jobportals.update','$job->id')}}" method="post" enctype="multipart/form-data" id="JobEditForm">
                        @csrf
                        @method('PUT')
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="contact-grids-tab pt-0">
                                    <ul class="nav nav-underline" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#basic-info" type="button" role="tab" aria-selected="true">Basic Information</button>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="basic-info" role="tabpanel" aria-labelledby="info-tab" tabindex="0">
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
                                                                <input type="file" class="form-control image-sign" name="jobimage" id="images">
                                                            </div>
                                                            <a href="javascript:void(0);" class="btn btn-light btn-sm">Cancel</a>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <input type="hidden" name="id" id="job_id">
                                                    <label class="form-label">Job Title <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title" value="{{old('title')}}">
                                                    @error('title','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Job Description <span class="text-danger"> *</span></label>
                                                    <textarea rows="3" class="form-control @error('description') is-invalid @enderror" name="description" id="des"  value="{{old('description')}}"></textarea >
                                                    @error('description','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Job Category <span class="text-danger"> *</span></label>
                                                    <select class="select @error('catogery') is-invalid @enderror" name="catogery" id="catogery_id" value="{{old('catogery')}}">
                                                        <option>Select</option>
                                                        <option value="IOS">IOS</option>
                                                        <option value="Web & Application">Web & Application</option>
                                                        <option value="Networking">Networking</option>
                                                    </select>
                                                    @error('catogery','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Job Type <span class="text-danger"> *</span></label>
                                                    <select class="select @error('jobtype') is-invalid @enderror" name="jobtype" id="job_type" value="{{old('jobtype')}}">
                                                        <option>Select</option>
                                                        <option value="Full Time">Full Time</option>
                                                        <option value="Part Time">Part Time</option>
                                                    </select>
                                                    @error('jobtype','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Job Level <span class="text-danger"> *</span></label>
                                                    <select class="select @error('joblevel') is-invalid @enderror" name="joblevel" id="job_level">
                                                        <option>Select</option>
                                                        <option value="Team Lead">Team Lead</option>
                                                        <option value="Manager">Manager</option>
														<option value="Senior">Senior</option>
														<option value="junior">junior</option>
                                                    </select>
                                                    @error('joblevel','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Experience <span class="text-danger"> *</span></label>
                                                    <select class="select @error('experience') is-invalid @enderror" name="experience" id="experience">
                                                        <option>Select</option>
                                                        <option value="Entry Level">Entry Level</option>
                                                        <option value="Mid Level">Mid Level</option>
                                                        <option value="Expert">Expert</option>
                                                    </select>
                                                    @error('experience','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Qualification <span class="text-danger"> *</span></label>
                                                    <select class="select @error('qualification') is-invalid @enderror" name="qualification" id="qualifi_cation"  value="{{old('qualification') }}">
                                                        <option>Select</option>
                                                        <option value="Bachelore Degree">Bachelore Degree</option>
                                                        <option value="Master Degree">Master Degree</option>
                                                        <option value="others">Others</option>
                                                    </select>
                                                    @error('qualification','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Gender <span class="text-danger"> *</span></label>
                                                    <select class="select @error('gender') is-invalid @enderror" name="gender" id="gen"  value="{{old('gender') }}" >
                                                        <option>Select</option>
                                                        <option value="Male">Male</option>
                                                        <option value="female">Female</option>
                                                    </select>
                                                    @error('gender','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Min. Salary <span class="text-danger"> *</span></label>
                                                   <input type="text" class="form-control @error('minsalary') is-invalid @enderror" name="minsalary" id="min" value="{{old('minsalary') }}">
                                                   @error('minsalary','JobEditBag')
                                                   <div class="alert alert-danger">{{$message}}</div>
                                                   @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Max. Salary <span class="text-danger"> *</span></label>
                                                     <input type="text" class="form-control @error('maxsalary') is-invalid @enderror" name="maxsalary" id="max" value="{{old('maxsalary') }}">
                                                     @error('maxsalary','JobEditBag')
                                                     <div class="alert alert-danger">{{$message}}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3 ">
                                                    <label class="form-label">Job Expired Date <span class="text-danger"> *</span></label>
                                                    <div class="input-icon-end position-relative">
                                                        <input type="date" class="form-control @error('expire_date') is-invalid @enderror" placeholder="dd/mm/yyyy" name="expire_date" id="exdate" value="{{old('expire_date') }}">
                                                       @error('expire_date','JobEditBag')
                                                       <div class="alert alert-danger">{{$message}}</div>
                                                       @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Required Skills  <span class="text-danger"> *</span></label></label>
                                                    <input type="text" class="form-control @error('skills') is-invalid @enderror" name="skills" id="skill" value="{{old('skills') }}">
                                                    @error('skills','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Address <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" id="add"  value="{{old('address') }}">
                                                    @error('address','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Country <span class="text-danger"> *</span></label>
                                                    <select class="select @error('country') is-invalid @enderror" name="country" id="country"  value="{{old('country') }}">
														<option>Select</option>
														<option value="India">India</option>
														<option value="Australia">Australia</option>
													</select>
                                                    @error('country','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">State <span class="text-danger"> *</span></label>
                                                    <select class="select @error('state') is-invalid @enderror" name="state" id="st"  value="{{old('state') }}">
														<option>Select</option>
														<option value="TamilNadu">TamilNadu</option>
														<option value="Bella Vista">Bella Vista</option>
													</select>
                                                    @error('state','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">City <span class="text-danger"> *</span></label>
                                                    <select class="select @error('city') is-invalid @enderror" name="city" id="city" value="{{old('city') }}">
														<option>Select</option>
														<option value="coimbatore">coimbatore</option>
														<option value="San Francisco">San Francisco</option>
													</select>
                                                    @error('city','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Zip Code <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control @error('zipcode') is-invalid @enderror" name="zipcode" id="zip" value="{{ old('zipcode') }}">
                                                    @error('zipcode','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                             <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Status <span class="text-danger"> *</span></label>
                                                    <select class="select @error('status') is-invalid @enderror" name="status" id="status">
                                                        <option>Select</option>
                                                         @foreach(App\Enum\StatusData::cases() as $status)
                                                        <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('status','JobEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary" id="jobEditButton">Save </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
</div>

<!-- /editjob -->

      


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
   $(document).ready(function() {
    $('#edit_post').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var id = button.data('id');
        var titile = button.data('title');
        var image = button.data('image');
        var catogery = button.data('catogery');
        var description = button.data('description');
        var jobtype = button.data('jobtype');
        var joblevel = button.data('joblevel');
        var experience = button.data('experience');
        var qualification = button.data('qualification');
        var gender    = button.data('gender');
        var minsalary = button.data('minsalary');
        var maxsalary = button.data('maxsalary');
        var expire    = button.data('expire');
        var skills    = button.data('skills');
        var address  = button.data('address');
        var country  = button.data('country');
        var state   = button.data('state');
        var city    = button.data('city');
        var zipcode = button.data('zipcode');
        var status = button.data('status');

        const $form = $('#JobEditForm');
        $form.attr('action',`jobs/update/${id}`);

        $('#job_id').val(id);
        $('#title').val(titile);
        $('#des').val(description);
        $('#min').val(minsalary);
        $('#max').val(maxsalary);
        $('#exdate').val(expire);
        $('#skill').val(skills);
        $('#add').val(address);
        $('#zip').val(zipcode);
        $('#catogery_id').val(catogery).trigger('change');
        $('#job_type').val(jobtype).trigger('change');
        $('#job_level').val(joblevel).trigger('change');
        $('#experience').val(experience).trigger('change');
        $('#qualifi_cation').val(qualification).trigger('change');
        $('#gen').val(gender).trigger('change');
        $('#country').val(country).trigger('change');
        $('#st').val(state).trigger('change');
        $('#city').val(city).trigger('change');
        $('#status').val(status).trigger('change');
       


    })
});
</script>


<script>
    $(document).ready(function() {
    $('#delete_modal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const id = button.data('id');
         $('#deleteJob').attr('action', 'jobs/delete/' + id);
         $('#de_id').val(id);
       
    });
});

</script>




<script>
    //modal submit oru click kazhinathum disabled aavan
    $(document).ready(function(){
        $('#jobcreateButton').click(function(e){
         $(this).prop('disabled', true);
        $(this).closest('form').submit();
        })
    })
</script>

<script>
    $(document).ready(function(){
        $('#jobEditButton').click(function(e){
            $(this).prop('disabled',true);
            $(this).closest('form').submit();
        })
    })
</script>

@if($errors->hasBag('JobAddBag'))
<script>
    //validation error indel modal open aaavan vendit
    document.addEventListener('DOMContentLoaded',function(){
        const modalElement = document.getElementById('add_post');
        if(modalElement){
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    })

</script>
@endif


@if($errors->hasBag('JobEditBag'))
<script>
    document.addEventListener('DOMContentLoaded',function(){
        const modalElement = document.getElementById('edit_post');
        if(modalElement){
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    })
</script>
@endif

<script>
    $(document).ready(function(){
        $('#DeleteJobButton').click(function(e){
            $(this).prop('disabled',true)
            $(this).closest('form').submit();
        })
    })
</script>









@endsection