@extends('layouts/master')

@section('title', ' Project-Management')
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
                        <h2 class="mb-1">Projects</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="index.html"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                  Projects
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Project list</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                       
                        <div class="mb-2">
                          @canany(['project_create','project_all'])
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_project" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Project</a>
                          @endcanany
                        </div>
                        <div class="ms-2 head-icons">
                            <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
								<i class="ti ti-chevrons-up"></i>
							</a>
                        </div>
                    </div>
                </div>
                <!-- /Breadcrumb -->
      <!-- Project Info -->
       @canany(['project_read','project_all'])
                <div class="row">
                    <div class="col-xl-2 col-md-6 d-flex">
                        <div class="card flex-fill">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-2">
                                            <span class="p-2 br-10 bg-pink-transparent border border-pink d-flex align-items-center justify-content-center">
												<i class="ti ti-users-group text-pink fs-18"></i>
											</span>
                                        </div>
                                        <div>
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Total Project</p>
                                            <h4>{{$totalProject}}</h4>
                                        </div>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 d-flex">
                        <div class="card flex-fill">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-2">
                                            <span class="p-2 br-10 bg-success-transparent border border-success d-flex align-items-center justify-content-center">
												<i class="ti ti-user-share fs-18"></i>
											</span>
                                        </div>
                                        <div>
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Active Projects</p>
                                            <h4>{{$activeCount}}</h4>
                                        </div>
                                    </div>
                                    <span class="badge bg-transparent-primary text-primary d-inline-flex align-items-center fw-normal">
										<i class="ti ti-arrow-wave-right-down me-1"></i>
									
                          
									</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 d-flex">
                        <div class="card flex-fill">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-2">
                                            <span class="p-2 br-10 bg-info-transparent border border-info d-flex align-items-center justify-content-center">
												<i class="ti ti-user-share fs-18"></i>
											</span>
                                        </div>
                                        <div>
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1"> INActive Projects</p>
                                            <h4>{{$inactiveCount}}</h4>
                                        </div>
                                    </div>
                                    <span class="badge bg-transparent-primary text-primary d-inline-flex align-items-center fw-normal">
										<i class="ti ti-arrow-wave-right-down me-1"></i>
									
	                              
									</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 d-flex">
                        <div class="card flex-fill">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-2">
                                            <span class="p-2 br-10 bg-danger-transparent border border-danger d-flex align-items-center justify-content-center">
												<i class="ti ti-user-share fs-18"></i>
											</span>
                                        </div>
                                        <div>
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">High Priority Project</p>
                                            <h4>{{$highPriority}}</h4>
                                        </div>
                                    </div>
                                    <span class="badge bg-transparent-primary text-primary d-inline-flex align-items-center fw-normal">
										<i class="ti ti-arrow-wave-right-down me-1"></i>
								

									</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 d-flex">
                        <div class="card flex-fill">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-2">
                                            <span class="p-2 br-10 bg-warning-transparent border border-medium d-flex align-items-center justify-content-center">
												<i class="ti ti-user-share fs-18"></i>
											</span>
                                        </div>
                                        <div>
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">medium Priority Project</p>
                                            <h4>{{$mediumPriority}}</h4>
                                        </div>
                                    </div>
                                    <span class="badge bg-transparent-primary text-primary d-inline-flex align-items-center fw-normal">
										<i class="ti ti-arrow-wave-right-down me-1"></i>
											

									</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 d-flex">
                        <div class="card flex-fill">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-2">
                                            <span class="p-2 br-10 bg-info-transparent border border-info d-flex align-items-center justify-content-center">
												<i class="ti ti-user-share fs-18"></i>
											</span>
                                        </div>
                                        <div>
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Low Priority Project</p>
                                            <h4>{{$lowPriority}}</h4>
                                        </div>
                                    </div>
                                    <span class="badge bg-transparent-primary text-primary d-inline-flex align-items-center fw-normal">
										<i class="ti ti-arrow-wave-right-down me-1"></i>
										
                          
									</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                   
                </div>
        @endcanany
                <!-- /Project Info -->
                <!-- Project list -->
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                        <h5>Project List</h5>
                        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                            <div class="dropdown me-3">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
									Select Status
								</a>
                                <ul class="dropdown-menu  dropdown-menu-end p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Active</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Inactive</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="custom-datatable-filter table-responsive">
                         
                             <button onclick="exportTable()" class="btn btn-primary mt-1 ms-1">Export Excel</button>
                       
                            <!-- <button onclick="exportPDF()" class="btn btn-primary mt-1">Export Pdf</button> -->
                            <table class="table datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Project ID</th>
                                        <th>Project Name</th>
                                        <th>Project Manager</th>
                                        <th>Team</th>
                                        <th>Team Leader</th>
                                        <th>Client Name</th>
                                        <th>Description</th>
                                        <th>Start date</th>
                                        <th>End date</th>
                                        <th>Files</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>
                                          @canany(['project_write','project_delete','project_all'])
                                            Actions
                                          @endcanany
                                        </th>
                                    </tr>
                                </thead>
                        <tbody>
    @foreach($projects as $project)
    <tr>   
        <td><a href="#">{{ $loop->iteration }}</a></td>
        <td>
            <h5 class="fw-medium"><a href="#">{{ $project->project_name }}</a></h5>
        </td>
        <td>
            <div class="d-flex align-items-center file-name-icon">
                @foreach($project->projectManagers as $man)
                    <h6 class="fw-normal"><a href="javascript:void(0);"> {{ $man->name }}</a></h6>
                @endforeach
            </div>
        </td>
        <td>
            <div class="avatar-list-stacked avatar-group-sm">
                @foreach($project->projectMembers as $prjmember)
                    @if($loop->iteration <= 2)
                        <span class="avatar avatar-rounded">
                            {{-- Added optional chaining placeholder fallback if profile or avatar is missing --}}
                            <img class="border border-white" src="{{ asset('storage/' . ($prjmember->profile->avatar ?? 'default-avatar.png')) }}" alt="img">
                        </span>
                        <span>{{ $prjmember->name }}</span>
                    @endif
                @endforeach
                
                @if($project->projectMembers->count() > 2)
                    <a class="avatar bg-primary avatar-rounded text-fixed-white fs-12 fw-medium" href="javascript:void(0);">
                        +{{ $project->projectMembers->count() - 2 }}
                    </a>
                @endif
            </div>
        </td>
        <td>
            @foreach($project->projectTls as $TL)
                <span class="badge badge-secondary">{{ $TL->name }}</span>
            @endforeach
        </td>
        <td>
            @foreach($project->projectClients as $clientdata)
                <h6 class="fw-bold">{{ $clientdata->name }}</h6>
            @endforeach
        </td>
        <td>
            <p class="text-truncate">{{ $project->description }}</p>
        </td>
        <td>
            <h6 class="text-success">{{ $project->start_date ?? 'N/A' }}</h6>
        </td>
        <td>
            <h6 class="text-danger">{{ $project->end_date ?? 'N/A' }}</h6>
        </td>
        <td>   
            @if(!empty($project->file_name))
                <div class="d-flex flex-column gap-2">
                    @foreach(explode(',', $project->file_name) as $file)
                        @if(trim($file)) 
                        <a href="{{ asset('storage/' . trim($file)) }}" 
                           download 
                           class="btn btn-sm btn-outline-primary shadow-sm"
                           target="_blank">
                            <i class="ti ti-download"></i> documents
                        </a>
                        @endif
                    @endforeach
                </div>
            @else
                <span class="text-muted small">No files available</span>
            @endif
        </td>
        <td>
            @if($project->priority->value == 'high')
                <span class="badge badge-success d-inline-flex align-items-center badge-xs">
                    <i class="ti ti-point-filled me-1"></i> {{ $project->priority }}
                </span>
            @elseif($project->priority->value == 'medium')
                <span class="badge badge-warning d-inline-flex align-items-center badge-xs">
                    <i class="ti ti-point-filled me-1"></i> {{ $project->priority }}
                </span>
            @else
                <span class="badge badge-info d-inline-flex align-items-center badge-xs">
                    <i class="ti ti-point-filled me-1"></i> {{ $project->priority->value ?? 'low' }}
                </span>
            @endif
        </td>
        <td>
          
            <span class="badge {{ ($project->status->value ?? $project->status) == 'active' ? 'badge-success' : 'badge-danger' }} d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-point-filled me-1"></i>
                                        {{ $project->status->value ?? $project->status }}
                                    </span>
        </td>
        <td>
            <div class="action-icon d-inline-flex">
                @canany(['project_write', 'project_all'])
                    <a href="#" class="me-2 edit-btn" data-bs-toggle="modal" data-bs-target="#edit_project" 
                       data-id="{{ $project->id }}" 
                       data-project_name="{{ $project->project_name }}"
                       data-start_date="{{ $project->start_date }}" 
                       data-end_date="{{ $project->end_date }}"
                       data-project_value="{{ $project->project_value }}" 
                       data-price_type="{{ $project->price_type }}"
                       data-description="{{ $project->description }}" 
                       data-logo="{{ $project->logo }}"
                       data-priority="{{ $project->priority }}" 
                       data-status="{{ $project->status }}"
                       data-file_name="{{ $project->file_name }}"
                  
                       data-project_member="{{ $project->projectMembers->pluck('id')->toJson() }}"
                       data-project_tl="{{ $project->projectTls->pluck('id')->toJson() }}"
                       data-project_manager="{{ $project->projectManagers->pluck('id')->toJson() }}"
                       data-project_client="{{ $project->projectClients->pluck('id')->toJson() }}">
                       <i class="ti ti-edit"></i> 
                    </a>
                @endcanany
                @canany(['project_delete','project_all'])
                 <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal" data-id="{{$project->id}}"><i class="ti ti-trash"></i></a>  
                 @endcanany
                 @canany(['project_write','project_all'])           
               <a href="{{route('tasks.edit', ['id' => Crypt::encrypt($project->id)])}}"><i class="ti ti-plus"></i></a>
                @endcanany
            </div>
        </td>
    </tr>
    @endforeach
</tbody>

                            </table>
                        
                                 
                        </div>
                    </div>
               
                </div>
                <!-- / Project list  -->

</div>

 <!-- Add Project -->
<div class="modal fade" id="add_project" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
       <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <h4 class="modal-title">Add New Project</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{route('projects.store')}}" method="post"   enctype="multipart/form-data">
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
                            Members
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">

                    <!-- BASIC TAB -->
                    <div class="tab-pane fade show active" id="basic-info">
                       <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                                    <div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                                        <i class="ti ti-photo text-gray-2 fs-16"></i>
                                                    </div>
                                                    <div class="profile-upload">
                                                        <div class="mb-2">
                                                            <h6 class="mb-1">Upload Project Logo</h6>
                                                            <p class="fs-12">Image should be below 4 mb</p>
                                                        </div>
                                                        <div class="profile-uploader d-flex align-items-center">
                                                            <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                                Upload
                                                                <input type="file" class="form-control image-sign" name="logo" >
                                                            </div>
                                                            <a href="javascript:void(0);" class="btn btn-light btn-sm">Cancel</a>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                   
                                                    <label class="form-label">Project Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control @error('project_name') is-invalid @enderror" name="project_name" >
                                                     @error('project_name','projectAddBag')
                                                   <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Client <span class="text-danger">*</span></label>
                                                    <select class="select @error('clients') is-invalid @enderror" name="clients" >
                                                        <option>Select</option>
                                                      @forelse($clients as $client)
                                                        <option value="{{$client->id}}"> {{$client->name}}</option>
                                                        @empty
                                                        <h2>no data found</h2>
                                                      @endforelse
										            </select>
                                                    @error('clients','projectAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                                            <div class="input-icon-end position-relative">
                                                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" placeholder="dd/mm/yyyy" name="start_date" id="fromsDate"> 
                                                                @error('start_date','projectAddBag')
                                                                <div class="alert alert-danger">{{$message}}</div>
                                                                @enderror
                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">End Date <span class="text-danger">*</span></label>
                                                            <div class="input-icon-end position-relative">
                                                              
                                                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" placeholder="dd/mm/yyyy" name="end_date" id="endsDate">
                                                                @error('end_date','projectAddBag')
                                                                <div class="alert alert-danger">{{$message}}</div>
                                                                @enderror
                                                             
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Priority <span class="text-danger">*</span></label>
                                                            <select class="select @error('priority') is-invalid @enderror" name="priority">
                                                                <option >Select</option>
                                                                @foreach(App\Enum\PriorityData::cases() as $priority)
                                                            <option value="{{ $priority->value }}">{{ ucfirst($priority->name) }}</option>
                                                            @endforeach
												            </select>
                                                            @error('priority','projectAddBag')
                                                            <div class="alert alert-danger">{{$message}}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Project Value <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control @error('project_value') is-invalid @enderror"  name="project_value">
                                                            @error('project_value','projectAddBag')
                                                            <div class="alert alert-danger">{{$message}}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Price Type <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control @error('price_type') is-invalid @enderror" name="price_type">
                                                            @error('price_type','projectAddBag')
                                                            <div class="alert alert-danger">{{$message}}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Description <span class="text-danger">*</span></label>
                                                  <textarea name="description" class="form-control @error('description') is-invalid @enderror " ></textarea>
                                                  @error('description','projectAddBag')
                                                  <div class="alert alert-danger">{{$message}}</div>
                                                  @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="input-block mb-0">
                                                    <label class="form-label">Upload Files</label>
                                                    <input class="form-control @error('file_name') is-invalid @enderror" type="file" name="file_name">
                                                    @error('file_name','projectAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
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
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">members <span class="text-danger">*</span></label>
                                                    <select class="select " multiple name="members[]">
                                                        <option>Select</option>
                                                        @foreach($members as $member)
                                                        <option value="{{$member->id}}">{{$member->name}}</option>
                                                        @endforeach
                                                        
										            </select>
                                                   
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Project Manager <span class="text-danger">*</span></label>
                                                    <select class="select @error('projectmanagers[]') is-invalid @enderror" name="projectmanagers[]" >
                                                        <option>Select</option>
                                                        @foreach($manager as $pm)
                                                        <option value="{{$pm->id}}">{{$pm->name}}</option>

                                                        @endforeach
										            </select>
                                                    @error('projectmanagers','projectAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">TEAM LEAD <span class="text-danger">*</span></label>
                                                    <select class="select @error('teamleads[]') is-invalid @enderror" name="teamleads[]" multiple >
                                                        <option>Select</option>
                                                       
                                                        @foreach($teamlead as $tl)
                                                        <option value="{{$tl->id}}">{{$tl->name}}</option>
                                                        @endforeach
										            </select>
                                                     @error('teamleads','projectAddBag')
                                                     <div class="alert alert-danger">{{$message}}</div>
                                                     @enderror
                                                </div>
                                            </div>
                                          

                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                                    <select class="select @error('status') is-invalid @enderror" name="status">
                                                        <option>Select</option>
                                                         @foreach(App\Enum\StatusData::cases() as $status)
                                                        <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                                        @endforeach
										            </select>
                                                    @error('status','projectAddBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <!-- Footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" id="backBtn">
                                        Back
                                    </button>
                                    <button type="submit" class="btn btn-primary" id="createProject">
                                        Save
                                    </button>
                                </div>
                 

                    </div>

                </div>
            </form>

        </div>
    </div>
</div>
<!-- /Add Project -->

<!-- Edit Project -->
<div class="modal fade" id="edit_project" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Edit project</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{route('projects.update','$project->id')}}" method="post" enctype="multipart/form-data" id="projectEdit">
                @csrf
                @method('PUT')

                <!-- Tabs -->
                  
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
                            Members
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">

                    <!-- BASIC TAB -->
                    <div class="tab-pane fade show active" id="edit-basic-info">
                        <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                                    <div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                                        <i class="ti ti-photo text-gray-2 fs-16"></i>
                                                    </div>
                                                    <div class="profile-upload">
                                                        <div class="mb-2">
                                                            <h6 class="mb-1">Upload Project Logo</h6>
                                                            <p class="fs-12">Image should be below 4 mb</p>
                                                        </div>
                                                        <div class="profile-uploader d-flex align-items-center">
                                                            <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                                Upload
                                                                <input type="file" class="form-control image-sign" name="logo" id="logos">
                                                            </div>
                                                            <a href="javascript:void(0);" class="btn btn-light btn-sm">Cancel</a>
                                                          <!-- <div class="mb-5">
                                                              @if(!empty($project->logo))
                                                                <p class="mt-2 mb-1">Current:</p>
                                                                <img src="{{ asset('storage/'.$project->logo) }}" width="50" class="img-thumbnail">
                                                             @else
                                                             <h2>no images</h2>
                                                            @endif
                                                        </div> -->
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                       <input type="hidden" name="id" id="pj_id">
                                                    <label class="form-label">Project Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control @error('project_name') is-invalid @enderror  " name="project_name" id="prjname" value="{{old('project_name')}}">
                                                    @error('project_name','projectEditBag')
                                                      <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Client <span class="text-danger">*</span></label>
                                                   <select class="select @error('clients') is-invalid @enderror" name="clients" id="client"value="{ {old('clients')}}">
                                                        <option>Select</option>
                                                        @forelse($clients as $client)
                                                        <option value="{{$client->id}}"> {{$client->name}}</option>
                                                        @empty
                                                        <h2>no data found</h2>
                                                      @endforelse
										            </select>
                                                    @error('clients','projectEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                                            <div class="input-icon-end position-relative">
                                                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" placeholder="dd/mm/yyyy" name="start_date" id="startdate" value="{{old('start_date')}}">
                                                                @error('start_date','projectEditBag')
                                                                <div class="alert alert-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">End Date <span class="text-danger">*</span></label>
                                                            <div class="input-icon-end position-relative">
                                                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" placeholder="dd/mm/yyyy" name="end_date" id="enddate" value="{{old('end_date')}}">
                                                               @error('end_date','projectEditBag')
                                                               <div class="alert alert-danger">{{$message}}</div>
                                                               @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Priority <span class="text-danger">*</span></label>
                                                            <select class="select @error('priority') is-invalid @enderror" name="priority" id="priority" value="{{old('priority')}}">
                                                                 @foreach(App\Enum\PriorityData::cases() as $priority)
                                                            <option value="{{ $priority->value }}">{{ ucfirst($priority->name) }}</option>
                                                            @endforeach
												            </select>
                                                            @error('priority','projectEditBag')
                                                            <div class="alert alert-danger">{{$message}}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Project Value <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control @error('project_value') is-invalid @enderror"  name="project_value" id="pjvalue" value="{{old('project_value')}}">
                                                            @error('project_value','projectEditBag')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Price Type <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control @error('price_type') is-invalid @enderror" name="price_type" id="pctype" value="{{old('price_type')}}">
                                                            @error('price_type','projectEditBag')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Description <span class="text-danger">*</span></label>
                                                  <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="des" value="{{old('description')}}"></textarea>
                                                  @error('description','projectEditBag')
                                                  <div class="alert alert-danger">{{ $message }}</div>
                                                  @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="input-block mb-0">
                                                    <label class="form-label">Upload Files </label>
                                                    <input class="form-control @error('file_name') is-invalid @enderror" type="file" name="file_name" id="filename" value="{{old('file_name')}}">
                                                    @error('file_name','projectEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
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
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">members <span class="text-danger">*</span></label>
                                                    <select class="select @error('members[]') is-invalid @enderror"  name="members[]"  id="member" multiple value="{{old('members[]')}}">
                                                      <option>select</option>
                                                        @foreach($members as $member)
                                                        <option value="{{$member->id}}">{{$member->name}}</option>
                                                        @endforeach

										            </select>
                                                @error('members','projectEditBag')
                                                <div class="alert alert-danger">{{$message}}</div>
                                                @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Project Manager <span class="text-danger">*</span></label>
                                                    <select class="select @error('projectmanager[]') is-invalid @enderror" name="projectmanagers[]" id="manger"  multiple  value="{{old('projectmanagers[]')}}">
                                                      <option>select</option>
                                                        @foreach($manager as $pm)
                                                        <option value="{{$pm->id}}">{{$pm->name}}</option>

                                                        @endforeach
										            </select>
                                                    @error('projectmanager','projectEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">TEAM LEAD <span class="text-danger">*</span></label>
                                                    <select class="select @error('teamleads') is-invalid @enderror" name="teamleads[]" multiple="multiple" id="tl" value="{{old('teamleads[]')}}">
                                                        @foreach($teamlead as $tl)
                                                        <option value="{{$tl->id}}">{{$tl->name}}</option>

                                                        @endforeach
										            </select>
                                                    @error('teamlead','projectEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                          

                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                                    <select class="select @error('status') is-invalid @enderror" name="status" id="st" value="{{old('status')}}">
                                                        <option>select</option>
                                                        @foreach(App\Enum\StatusData::cases() as $status)
                                                        <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                                        @endforeach
										            </select>
                                                    @error('status','projectEditBag')
                                                    <div class="alert alert-danger">{{$message}}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                             <!-- Footer -->
                                
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" id="editBackBtn">
                                Back
                            </button>
                            <button type="submit" class="btn btn-primary" id="updateProject">
                                Update
                            </button>
                        </div>
                 

                    </div>

                </div>
            </form>

        </div>
    </div>
</div>

<!-- /Edit Project -->

  
<!-- Delete Modal -->
        <div class="modal fade" id="delete_modal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <form action="{{route('projects.destroy','$project->id')}}" method="post" id="deleteProject">
                            @csrf
                            @method('DELETE')
                        <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                              <input type="hidden" name="id" id="de_id">    
					<i class="ti ti-trash-x fs-36"></i>
				</span>
                        <h4 class="mb-1">Confirm Delete</h4>
                        <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.</p>
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                        </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
 <!-- /Delete Modal -->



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
<script>
document.getElementById('editNextBtn')?.addEventListener('click', function () {
    new bootstrap.Tab(document.getElementById('edit-permission-tab')).show();
});
document.getElementById('editBackBtn')?.addEventListener('click', function () {
    new bootstrap.Tab(document.getElementById('edit-basic-tab')).show();
});
</script>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function() {
    $(document).on('click', '.edit-btn', function() {
   
        const id   = $(this).data('id');
        const logo = $(this).data('logo');
        const project = $(this).data('project_name');
        const startdate = $(this).data('start_date');
        const enddate = $(this).data('end_date');
        const projectvalue = $(this).data('project_value');
        const projectPrice = $(this).data('price_type');
        const description = $(this).data('description');
        const priority = $(this).data('priority');
        const status   = $(this).data('status');
        const projectmembers = $(this).data('project_member'); 
        const projectTl = $(this).data('project_tl') ; 
        const projectClients = $(this).data('project_client');
        const projectManger  = $(this).data('project_manager') ;
        const fileName = $(this).data('file_name');

    
        const $form = $('#projectEdit');
        $form.attr('action', `/projects/${id}`); 

       
        $('#pj_id').val(id);
        $('#prjname').val(project);
        $('#startdate').val(startdate);
        $('input[name="end_date"]').val(enddate);
        $('#pjvalue').val(projectvalue);
        $('#pctype').val(projectPrice);
        $('#des').val(description);
        $('#filename').val('');

        $('#priority').val(priority).trigger('change');
        $('#st').val(status).trigger('change');

        $('#client').val(projectClients).trigger('change');

        $('#member').val(projectmembers).trigger('change');
        $('#tl').val(projectTl).trigger('change');
        $('#manger').val(projectManger).trigger('change');
      
    });
});

</script>
<script>
    $(document).ready(function() {
    $('#delete_modal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const id = button.data('id');
         $('#deleteProject').attr('action', '/projects/' + id);
         $('#de_id').val(id);
       
    });
});

</script>
<script>
       $(document).ready(function(){
    $('#createProject').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });
</script>

<script>
       $(document).ready(function(){
       $('#updateProject').click(function(e){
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
    a.download = 'Project.xls';
    a.click();
}
</script>



<script> 
//for create
    const startCreate = document.getElementById('fromsDate');
    const endCreate   = document.getElementById('endsDate');

    if (startCreate && endCreate) {
        startCreate.addEventListener('change', function() {
            if (this.value) {
            endCreate.min = this.value;
            }
        })
    }
</script>
<script>
       const fromDate = document.getElementById('startdate');
    const endDate  = document.getElementById('enddate');
    if (fromDate && endDate) {
        fromDate.addEventListener('change', function() {
            if (this.value) {
                endDate.min = this.value;
            }
        })
    }


</script>

@if ($errors->hasBag('projectAddBag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('add_project');
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
@endif
@if ($errors->hasBag('projectEditBag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('edit_project');
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
@endif

@endsection