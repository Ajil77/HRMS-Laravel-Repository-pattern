@extends('layouts/master')

@section('title', 'Task-Management')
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
                        <h2 class="mb-1">Tasks</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="#"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Employee
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Tasks</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="my-xl-auto right-content d-flex">
                        @canany(['task_create','task_all'])
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_task" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Task</a>
                        </div>
                        @endcanany
                        <div class="head-icons ms-2 mb-0">
                            <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
                                <i class="ti ti-chevrons-up"></i>
                            </a>
                        </div>
                       
                    </div>
                </div>
                <!-- /Breadcrumb -->

                 <!-- TAsks Info -->
                  @canany(['task_read','task_all'])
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
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Total Tasks</p>
                                            <h4>{{$taskDetails->count()}}</h4>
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
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Pending Tasks</p>
                                            <h4>{{$pendingTaskCounts}}</h4>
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
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Onhold Tasks</p>
                                            <h4>{{$onHoldTaskCounts}}</h4>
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
                                            <span class="p-2 br-10 bg-warning-transparent border border-warning d-flex align-items-center justify-content-center">
												<i class="ti ti-user-share fs-18"></i>
											</span>
                                        </div>
                                        <div>
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Inprogress Tasks</p>
                                            <h4>{{$inProgressTaskCounts}}</h4>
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
												<i class="ti ti-user-pause fs-18"></i>
											</span>
                                        </div>
                                        <div>
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Completed Tasks </p>
                                            <h4>{{$completedTaskCounts}}</h4>
                                          
                                        </div>
                                    </div>
                                    <span class="badge bg-transparent-dark text-dark d-inline-flex align-items-center fw-normal">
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
												<i class="ti ti-user-plus fs-18"></i>
											</span>
                                        </div>
                                        <div>
                                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">New Tasks</p>
                                            <h4></h4>
                                            
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endcanany  
                <!-- /Tasks Info -->
           <div class="card-body p-0">
                        <div class="custom-datatable-filter table-responsive">
                             <button onclick="exportTable()" class="btn btn-primary mt-1 ms-1">Export Excel</button>
                            @canany(['task_read','task_all'])
                             <table class="table datatable">
                                <thead class="thead-light">
                                  
                                 <tr>
                                        
                                        <th>Task ID</th>
                                        <th>Task Name</th>
                                        <th>Project Name</th>
                                        <th>Due_date </th>
                                        <th>Task  members</th>
                                        <th> Description</th>
                                        <th>Assignee </th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Files</th>
                                        <th>
                                         @canany(['task_write','task_delete','task_all'])
                                            Actions
                                         @endcanany
                                            
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($taskDetails as $task)
                                    <tr>
                                        
                                       
                                        <td><a href="#">{{$loop->iteration}}</a></td>
                                        <td>
                                            <h6 class="fw-medium"> {{$task->title}}</h6>
                                        </td>
                                        <td>
                                          <h6 class="fw-medium fw-bold"> {{$task->project->project_name}}</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center file-name-icon">

                                              
                                                
                                                 <h6 class="text-warning"> {{ $task->due_date }}</h6>
                                           
                                                 
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="avatar-list-stacked avatar-group-sm">
                                                @foreach($task->taskMembers as $prjmember)
                                                    @if($loop->iteration <= 2)
                                                        <span class="avatar avatar-rounded">
                                                           <img class="border border-white" src="{{asset('storage/' . $prjmember->profile->avatar)}}" alt="img">
                                                        </span>
                                                        <span>{{$prjmember->name}}</span>
                                                       
                                                    @endif
                                                @endforeach
                                              
                                            </div>

                                        </td>
                                        <td>
                                             
                                                <span class="badge badge-secondary">{{ $task->description }}</span>
                                             
                                        </td>
                                        <td>
                                              @foreach($task->taskUsers as $assignUser)
                                        
                                               
                                                <h6 class="fs-12">{{$assignUser->name}}</h6>
                                           
                                        
                                        @endforeach
                                        </td>
                                        <td>
                                         @if($task->priority->value == 'high')
                                            <span class="badge badge-success d-inline-flex align-items-center badge-xs">
                                                <i class="ti ti-point-filled me-1"></i> {{ $task->priority }}
                                            </span>
                                        @elseif($task->priority->value == 'medium')
                                            <span class="badge badge-warning d-inline-flex align-items-center badge-xs">
                                                <i class="ti ti-point-filled me-1"></i> {{ $task->priority }}
                                            </span>
                                        @else
                                            <span class="badge badge-info d-inline-flex align-items-center badge-xs">
                                                <i class="ti ti-point-filled me-1"></i> {{ $task->priority->value ?? 'low' }}
                                            </span>
                                        @endif
                                                                    
                                        </td>
                                        <td>
                                              @if($task->status->value == 'inprogress')
                                               <span class="badge badge-warning d-inline-flex align-items-center badge-xs">
                                                    <i class="ti ti-point-filled me-1"></i> {{ $task->status }}
                                                    </span>
                                                @elseif($task->status->value == 'completed')
                                                    <span class="badge badge-success d-inline-flex align-items-center badge-xs">
                                                        <i class="ti ti-point-filled me-1"></i> {{ $task->status }}
                                                    </span>
                                                @elseif($task->status->value == 'pending')
                                                    <span class="badge badge-primary d-inline-flex align-items-center badge-xs">
                                                        <i class="ti ti-point-filled me-1"></i> {{ $task->status }}
                                                    </span>
                                                @else
                                                    <span class="badge badge-info d-inline-flex align-items-center badge-xs">
                                                        <i class="ti ti-point-filled me-1"></i> {{ $task->status ?? 'onhold' }}
                                                    </span>
                                                    
                                                @endif

                                        </td>
                                <td>
                                    @if(!empty($task->file_name))
                                        <div class="d-flex flex-column gap-2">
                                            @foreach(explode(',', $task->file_name) as $file)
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
                                            <div class="action-icon d-inline-flex">
                                           @canany(['task_write','task_all'])
                                                <a href="#" class="me-2 edit-btn" data-bs-toggle="modal" data-bs-target="#edit_task" 
                                                 data-id="{{$task->id}}"
                                                data-title = "{{$task->title}}"
                                                data-date  ="{{$task->due_date}}"
                                                data-status = "{{$task->status}}"
                                                data-priority = "{{$task->priority}}"
                                                data-description = "{{$task->description}}"
                                                data-member = "{{$task->TaskMembers->pluck('id')}}"
                                               data-project = "{{$task->project->id}}"
                                                data-file="{{ implode(',', (array) $task->file_name) }}"      
                                                ><i class="ti ti-edit"></i></a>
                                            @endcanany
                                               @canany(['task_delete','task_all'])
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                data-id="{{$task->id}}" ><i class="ti ti-trash"></i></a>
                                              @endcanany
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach

                                </tbody>
                    </table>
                    @endcanany    
                        
                          
                        

                </div>
            </div>
</div>



  <!-- Add Task -->
        <div class="modal fade" id="add_task">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add New Task </h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form action="{{route('tasks.store')}}" method="post"  enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title">
                                        @error('title','postAddBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Due Date <span class="text-danger">*</span></label>
                                        <div class="input-icon-end position-relative">
                                            <input type="date" class="form-control @error('due_date') is-invalid @enderror" placeholder="dd/mm/yyyy" name="due_date">
                                            @error('due_date','postAddBag')
                                            <div class="alert alert-danger">{{$message}}</div>
                                            @enderror 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Project <span class="text-danger">*</span></label>
                                        <select class="select @error('project_id') is-invalid @enderror" name="project_id" id="project_select">
                                            <option>Select</option>
                                            @foreach($projects as $project)
                                            <option value="{{$project->id}} " >{{$project->project_name}} </option>
                                            @endforeach
                                        </select>
                                        @error('project_id','postAddBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label me-2">Team Members <span class="text-danger">*</span></label>
                                        
                                          <select class="select @error('members') is-invalid @enderror" name="members[]" id="members_select" multiple>
                                            <option value="">Select a project first</option>
                                         </select>
                                         @error('members','postAddBag')
                                         <div class="alert alert-danger">{{$message}}</div>
                                         @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="select @error('status') is-invalid @enderror" name="status">
                                            <option>Select</option>
                                            @foreach(App\Enum\TaskStatus::cases() as $status)
                                                            <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                                            @endforeach
                                        </select>
                                        @error('status','postAddBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Priority <span class="text-danger">*</span></label>
                                        <select class="select @error('priority') is-invalid @enderror" name="priority">
                                            <option>Select</option>
                                             @foreach(App\Enum\PriorityData::cases() as $priority)
                                                            <option value="{{ $priority->value }}">{{ ucfirst($priority->name) }}</option>
                                                            @endforeach
                                        </select>
                                        @error('priority','postAddBag')
                                        <div class="alert alert-danger">{{ $message}}</div>
                                        @enderror
                                    </div>
                                </div>
                               
                                <div class="col-lg-12">
                                    <div class="mb-3"> 
                                        <label class="form-label">Descriptions </label>
                                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" ></textarea>
                                        @error('description','postAddBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Upload Attachment </label>
                
                                            <input type="file"  multiple class="form-control @error('file_name') is-invalid @enderror"  name="file_name[]" >
                                            @error('file_name','postAddBag')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                            
                            
                                     
                                        
                                   
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="createTask">Add New Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Add Task -->


        <!-- Edit Task -->
  
        <div class="modal fade" id="edit_task">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Task </h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form action="{{route('tasks.update','$task->id')}}" method="post"  enctype="multipart/form-data" id="TaskEdit">

                        @csrf
                        @method('put')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <input type="hidden" name="id" id="tas_id">
                                        <label class="form-label">Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="titlename" value="{{old('title')}}">
                                        @error('title','taskeditBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Due Date  <span class="text-danger">*</span></label>
                                        <div class="input-icon-end position-relative">
                                            <input type="date" class="form-control @error('due_date') is-invalid @enderror" placeholder="dd/mm/yyyy" name="due_date" id="duedate" value="{{old('due_date')}}"> 
                                            @error('due_date','taskeditBag')
                                            <div class="alert alert-danger">{{$message}}</div>
                                            @enderror 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Project <span class="text-danger">*</span></label>
                                        <select class="select @error('project_id') is-invalid @enderror" name="project_id" id="project_selects" value="{{old('project_id')}}">
                                            <option>Select</option>
                                            @foreach($projects as $project)
                                            <option value="{{$project->id}}" >{{$project->project_name}} </option>
                                            @endforeach
                                        </select>
                                        @error('project_id','taskeditBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label me-2">Team Members <span class="text-danger">*</span></label>
                                        
                                          <select class="select" name="members[]" id="members_selects" multiple  value="{{old('members[]')}}">
                                            <option value="">Select a project first</option>
                                         </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="select @error('status') is-invalid @enderror" name="status" id="st" value="{{old('status')}}">
                                            <option>Select</option>
                                             @foreach(App\Enum\TaskStatus::cases() as $status)
                                                            <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                                            @endforeach
                                        </select>
                                        @error('status','taskeditBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Priority <span class="text-danger">*</span></label>
                                        <select class="select @error('priority') is-invalid @enderror" name="priority" id="priority" value="{{old('priority')}}">
                                            <option>Select</option>
                                            @foreach(App\Enum\PriorityData::cases() as $priority)
                                                            <option value="{{ $priority->value }}">{{ ucfirst($priority->name) }}</option>
                                                            @endforeach
                                        </select>
                                        @error('priority','taskeditBag')
                                        <div class="alert alert-danger">{{ $message}}</div>
                                        @enderror
                                    </div>
                                </div>
                               
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Descriptions </label>
                                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="des" value="{{old('description')}}"></textarea>
                                        @error('description','taskeditBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Upload Attachment</label>
                                   
                                              
                                                <input type="file"  multiple class="form-control @error('file_name') is-invalid @enderror"  name="file_name[]" id="filename" value="{{old('file_name[]')}}">
                                                @error('file_name','taskeditBag')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                                
                                            </div>     
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="taskEdit">Edit Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Edit Task -->

   
        <!-- Delete Modal -->
        <div class="modal fade" id="delete_modal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <form action="{{route('tasks.destroy','$task->id')}}" method="post" id="deleteTasks">
                            @csrf
                            @method('delete')
                               <input type="hidden" name="id" id="de_id">
                        <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
							<i class="ti ti-trash-x fs-36"></i>
						</span>
                        <h4 class="mb-1">Confirm Delete</h4>
                        <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.</p>
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                          
                            <button class="btn btn-danger">Yes, Delete</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Delete Modal -->







<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<script>

    //excel export
function exportTable() {
    let table = document.querySelector('.datatable').outerHTML;
    let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(table);
    let a = document.createElement('a');
    a.href = url;
    a.download = 'Task.xls';
    a.click();
}
</script>




<script>
$(document).ready(function() {
    $("#project_select").change(function(){
        
        let projectId = $(this).val();
        let $memberSelect = $('#members_select');

      
        $memberSelect.empty().append('<option value="">Loading...</option>');

        if (projectId) {
            $.ajax({
                url: `/tasks/${projectId}`, 
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $memberSelect.empty().append('<option value="">Select Member</option>');
                    

                    $.each(data, function(index, member) {
                        $memberSelect.append(`<option value="${member.id}">${member.name}</option>`);
                    });
                }, 
                error: function(xhr, status, error) {
                    console.error("Error fetching members:", error);
                    $memberSelect.empty().append('<option value="">Error loading members</option>');
                }
            });
        } else {
            $memberSelect.empty().append('<option value="">Select Project First</option>');
        }
    });
});

</script>
<!-- update cheyan ulla  ajax -->
<script>
$(document).ready(function() {

    $("#project_selects").change(function(){
        let projectId = $(this).val();
        let $memberSelect = $('#members_selects');
        $memberSelect.empty().append('<option value="">Loading...</option>');
      
        if (projectId) {
            $.ajax({
                url: `/tasks/${projectId}`, 
                type: 'GET',
                success: function(data) {
                    $memberSelect.empty().append('<option value="">Select Member</option>');
                    

                    $.each(data, function(index, member) {
                        $memberSelect.append(`<option value="${member.id}">${member.name}</option>`);
                    });
                }, 
                error: function(xhr, status, error) {
                    console.error("Error fetching members:", error);
                    $memberSelect.empty().append('<option value="">Error loading members</option>');
                }
            });
        } else {
            $memberSelect.empty().append('<option value="">Select Project First</option>');
        }
    });

    $(document).on('click', '.edit-btn', function() {
  
        const id   = $(this).data('id');
        const title = $(this).data('title');
        const date = $(this).data('date');
        const project = $(this).data('project'); 

        const description = $(this).data('description');
        const priority = $(this).data('priority');
        const status   = $(this).data('status');
        const projectmembers = $(this).data('member'); 
        
  
        const file = $(this).data('file');
        
       
        const $form = $('#TaskEdit');
        $form.attr('action', `/tasks/${id}`); 

        $('#tas_id').val(id);
        $('#titlename').val(title);
        $('#duedate').val(date);
        $('#des').val(description);
        $('#filename').val('');
  
        $('#priority').val(priority).trigger('change');
        $('#st').val(status).trigger('change');
       // $('#members_selects').val(projectmembers).trigger('change');
        $('#project_selects').val(project).trigger('change');
   
     
    $.ajax({
        url: `/tasks/${project}`,
        type: 'GET',
       
        success: function(data) {
          
            let $memberSelect = $('#members_selects');
            $memberSelect.empty().append('<option value="">Select Member</option>');
            
            $.each(data, function(index, member) {
                $memberSelect.append(`<option value="${member.id}">${member.name}</option>`);
            });
            $memberSelect.val(projectmembers).trigger('change');
            console.log(project);
        }
        
    });
   
   
   
});
});
   

// <script>
// $(document).ready(function() {
//     $(document).on('click', '.edit-btn', function() {   
//         const id   = $(this).data('id');
//         const title = $(this).data('title');
//         const date = $(this).data('date');
//         const project = $(this).data('project');
//         const description = $(this).data('description');
//         const priority = $(this).data('priority');
//         const status   = $(this).data('status');
//         const projectmembers = $(this).data('member');    
//         const file = $(this).data('file');    
//         const $form = $('#TaskEdit');
//         $form.attr('action', `/tasks/edit/${id}`); 
//         $('#tas_id').val(id);
//         $('#titlename').val(title);
//         $('#duedate').val(date);
//         $('#des').val(description);
//         $('#filename').val('');
//         $('#priority').val(priority).trigger('change');
//         $('#st').val(status).trigger('change');
//         $('#project_selects').val(project).trigger('change');
//         $('#members_selects').val(projectmembers).trigger('change');
      
//     });
// });

</script>
<script>
    $(document).ready(function() {
    $('#delete_modal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const id = button.data('id');
         $('#deleteTasks').attr('action', '/tasks/' + id);
         $('#de_id').val(id);
       

       
       
    });
});

</script>

<script>
       $(document).ready(function(){
    $('#taskEdit').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });
</script>
<script>
       $(document).ready(function(){
    $('#createTask').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });
</script>



@if ($errors->hasBag('postAddBag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modalElement = document.getElementById('add_task');
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
@endif
@if ($errors->hasBag('taskeditBag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('edit_task');
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });


    //   @if(!empty($task->file_name))
                                              
    //                                                 <p class="mt-2 mb-1">Current:</p>
    //                                                 <h6>"{{ asset('storage/'.$task->file_name) }}"</h6>
    //                                          @else 
    //                                          <h2>no data</h2>
    //                                           @endif
                                              
</script>
@endif




@endsect
@endsection