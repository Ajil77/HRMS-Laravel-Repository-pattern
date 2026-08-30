@extends('layouts/master')

@section('title', 'Task-Board')
<link rel="icon" href="{{asset('assets/img/favicon.png')}}" type="image/x-icon">
@section('content')


  <div class="content ">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="ti ti-x"></i></button>
    </div>
    @endif


       
                <!-- Breadcrumb -->
                <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3 ">
                    <div class="my-auto mb-2 ">
                        <h2 class="mb-1 ">Task Board</h2>
                        <nav>
                            <ol class="breadcrumb mb-0 ">
                                <li class="breadcrumb-item ">
                                    <a href="#"><i class="ti ti-smart-home "></i></a>
                                </li>
                                <li class="breadcrumb-item ">
                                    Projects
                                </li>
                                <li class="breadcrumb-item active " aria-current="page ">Task Board</li>
                            </ol>
                        </nav>
                    </div>
             
                    <div class="mb-3">
                       <button onclick="exportToExcel()" class="btn btn-primary btn-sm"><i class="ti ti-file-spreadsheet me-1"></i> Export Excel</button>          
                    </div>
                 
                    </div>
                                      
                <div class="card ">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3 ">
                        <h4>{{$projects->project_name}} </h4>
                        <div class="d-flex align-items-center flex-wrap row-gap-3 ">
                           
                            <div class="d-flex align-items-center me-3 ">
                                <p class="mb-0 me-3 pe-3 border-end fs-14 ">Total Task : <span class="text-dark "> {{$projects->tasks->count()}} </span></p>
                                <p class="mb-0 me-3 pe-3 border-end fs-14 ">Pending : <span class="text-dark ">{{$pending->count()}} </span></p>
                                <p class="mb-0 me-3 pe-3 border-end fs-14 ">Completed : <span class="text-dark "> {{$completed->count()}} </span></p>
                                <p class="mb-0 me-3 pe-3 border-end fs-14 ">OnHold : <span class="text-dark "> {{$onhold->count()}} </span></p>
                                <p class="mb-0 fs-14 ">InProgress : <span class="text-dark "> {{$inprogress->count()}} </span></p>
                            </div>
                            <div class="input-icon-start position-relative ">
                                <span class="input-icon-addon ">
									<i class="ti ti-search "></i>
								</span>
                                <input type="text " class="form-control " placeholder="Search Project ">
                            </div>
                        </div>
                    </div>
                  
                    <div class="card-body ">
                      
                        <div class="tab-content " id="pills-tabContent ">
                            <div class="tab-pane fade show active " id="pills-home " role="tabpanel ">
                                <div class="d-flex align-items-start overflow-auto project-status pb-4 ">
                          
                                 <!-- pending card -->
                                      <div class="p-3 rounded bg-transparent-secondary w-100 me-3 ">
                                        <!-- status ne static aki -->
                                         <div class="bg-white p-2 rounded mb-2 ">
                                            <div class="d-flex align-items-center justify-content-between ">
                                                <div class="d-flex align-items-center ">
                                                    <span class="bg-soft-pink p-1 d-flex rounded-circle me-2 "><span class="bg-pink rounded-circle d-block p-1 "></span></span>
                                                    <h5 class="me-2 ">Pending</h5>
                                                    <span class="badge bg-light rounded-pill ">{{$pending->count()}}</span>
                                                   
                                                </div>
                                              
                                            </div>
                                        </div>
                                         
                                        <div class="kanban-drag-wrap status_data"  data-status ="pending">
                                                <div>

                                                    @forelse($pending as $completeddata)
                                                        <!-- Each Task Card -->
                                                      <div>
                                                <div class="card kanban-card task mb-2 " value="{{$completeddata->id}}">
                                                    <div class="card-body ">
                                                        <div class="d-flex align-items-center justify-content-between mb-3 ">
                                                            <div class="d-flex align-items-center ">
                                                                @if($completeddata->priority=='low')
                                                                  <span class="badge bg-danger badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                                @elseif($completeddata->priority=='high')
                                                                  <span class="badge bg-success badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                                @else
                                                                  <span class="badge bg-warning badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                                @endif
                                                            </div>
                                                            @canany(['task_write','task_all'])
                                                            <a href="#" class="me-2 edit-btn" data-bs-toggle="modal" data-bs-target="#edit_task" 
                                                              data-id="{{$completeddata->id}}" 
                                                              data-title="{{$completeddata->title}}"
                                                              data-date="{{$completeddata->due_date}}"
                                                              data-status="{{$completeddata->status}}"
                                                              data-description = "{{$completeddata->description}}"
                                                              data-priority="{{$completeddata->priority}}"
                                                              data-project="{{$projects->id}}"
                                                             data-file="{{ implode(',', (array) $completeddata->file_name) }}"    
                                                             data-member="{{ $completeddata->taskMembers->pluck('id') }}"
                                                           ><i class="ti ti-edit"></i></a>
                                                            @endcanany

                                                            @canany(['task_delete','task_all'])
                                                            <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                            data-id="{{$completeddata->id}}"
                                                            ><i class="ti ti-trash"></i></a>
                                                            @endcanany
                                                         
                                                        </div>
                                                        <div class="mb-2 ">
                                                            <h6 class="d-flex align-items-center ">{{$completeddata->title}} </h6>
                                                        </div>
                                                       
                                                        <p class="fw-medium mb-0 ">Due on : <span class="text-gray-9 "> {{$completeddata->due_date}}</span></p>
                                                        <div class="d-flex align-items-center justify-content-between border-top pt-2 mt-2 ">
                                                          
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                          @empty
                                            <div class="kanban-drag-wrap">
                                                    <!-- The Empty State Message -->
                                                    <div class="text-center p-4 bg-white rounded border border-dashed">
                                                        <i class="ti ti-clipboard-x fs-1 text-muted mb-2"></i>
                                                        <h6 class="text-dark">No data available</h6>
                                                        <p class="small text-muted">There are currently no tasks on hold.</p>
                                                      
                                                        <a href="#" class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#add_task">
                                                            <i class="ti ti-plus me-1"></i>Add New Task
                                                        </a>
                                                       
                                                    </div>
                                            </div>
                                                
                                            @endforelse
                                           
                                            <div class="pt-2 ">
                                            <a href="#" class="btn btn-white border border-dashed d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#add_task" data-status="pending">
                                                <i class="ti ti-plus me-1"></i>Add New Task
                                            </a>
                                        </div>
                                     
                                    </div>
                                        </div>
                                    </div>
                                <!-- /pendig card inde end -->
                                 <!-- inprogress card start -->
                                <div class="p-3 rounded bg-transparent-secondary w-100 me-3 ">
                                        <!-- status ne static aki -->
                                         <div class="bg-white p-2 rounded mb-2 ">
                                            <div class="d-flex align-items-center justify-content-between ">
                                                <div class="d-flex align-items-center ">
                                                    <span class="bg-soft-info p-1 d-flex rounded-circle me-2 "><span class="bg-info rounded-circle d-block p-1 "></span></span>
                                                    <h5 class="me-2 ">Inprogress</h5>
                                                    <span class="badge bg-light rounded-pill ">{{$inprogress->count()}}</span>
                                                </div>
                                              
                                            </div>
                                        </div>
                                        <div class="kanban-drag-wrap status_data" data-status="inprogress">
                                                <div class="kanban-drag-wrap">

                                                    @forelse($inprogress as $completeddata)
                                                        <!-- Each Task Card -->
                                                      <div>
                                                <div class="card kanban-card task mb-2 "  value="{{$completeddata->id}}">
                                                    <div class="card-body ">
                                                        <div class="d-flex align-items-center justify-content-between mb-3 ">
                                                            <div class="d-flex align-items-center ">
                                                             
                                                                  @if($completeddata->priority=='low')
                                                             
                                                                  <span class="badge bg-danger badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                              @elseif($completeddata->priority=='high')
                                                                  <span class="badge bg-success badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                              @else
                                                                  <span class="badge bg-warning badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                                @endif
                                                            </div>
                                                            @canany(['task_write','task_alls'])
                                                            <a href="#" class="me-2 edit-btn" data-bs-toggle="modal" data-bs-target="#edit_task" 
                                                              data-id="{{$completeddata->id}}" 
                                                              data-title="{{$completeddata->title}}"
                                                              data-date="{{$completeddata->due_date}}"
                                                              data-status="{{$completeddata->status}}"
                                                              data-description = "{{$completeddata->description}}"
                                                              data-priority="{{$completeddata->priority}}"
                                                              data-project="{{$projects->id}}"
                                                             data-file="{{ implode(',', (array) $completeddata->file_name) }}"    
                                                             data-member="{{ $completeddata->taskMembers->pluck('id') }}"
                                                            ><i class="ti ti-edit"></i></a>
                                                            @endcanany
                                                            @canany(['task_delete','task_all'])
                                                            <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                            data-id="{{$completeddata->id}}"
                                                            ><i class="ti ti-trash"></i></a>
                                                           @endcanany
                                                        </div>
                                                        <div class="mb-2 ">
                                                            <h6 class="d-flex align-items-center ">{{$completeddata->title}} </h6>
                                                        </div>
                                                       
                                                        <p class="fw-medium mb-0 ">Due on : <span class="text-gray-9 "> {{$completeddata->due_date}}</span></p>
                                                        <div class="d-flex align-items-center justify-content-between border-top pt-2 mt-2 ">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                          @empty
                                                <div class="kanban-drag-wrap">
                                                    <!-- The Empty State Message -->
                                                    <div class="text-center p-4 bg-white rounded border border-dashed">
                                                        <i class="ti ti-clipboard-x fs-1 text-muted mb-2"></i>
                                                        <h6 class="text-dark">No data available</h6>
                                                        <p class="small text-muted">There are currently no tasks on hold.</p>
                                                      
                                                        <a href="#" class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#add_task">
                                                            <i class="ti ti-plus me-1"></i>Add New Task
                                                        </a>
                                                      
                                                    </div>
                                                </div>
                                                
                                            @endforelse
                                           
                                            <div class="pt-2 ">
                                            <a href="#" class="btn btn-white border border-dashed d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#add_task" data-status="inprogress">
                                                <i class="ti ti-plus me-1"></i>Add New Task
                                            </a>
                                        </div>
                                    
                                    </div>
                                        </div>
                                </div>
                                        
                                <!-- /inprogress cardinde end -->

                                <!-- onhold card -->
                                <div class="p-3 rounded bg-transparent-secondary w-100 me-3 ">
                                        <!-- status ne static aki -->
                                         <div class="bg-white p-2 rounded mb-2 ">
                                            <div class="d-flex align-items-center justify-content-between ">
                                                <div class="d-flex align-items-center ">
                                                 <span class="bg-soft-warning p-1 d-flex rounded-circle me-2 "><span class="bg-warning rounded-circle d-block p-1 "></span></span>
                                                    <h5 class="me-2 ">Onhold</h5>
                                                    <span class="badge bg-light rounded-pill ">{{$onhold->count()}}</span>
                                                </div>
                                              
                                            </div>
                                        </div>
                                         
                                        <div class="kanban-drag-wrap status_data"  data-status="onhold">
                                                <div>

                                                    @forelse($onhold as $completeddata)
                                                        <!-- Each Task Card -->
                                                      <div>
                                                <div class="card kanban-card task mb-2 "  value="{{$completeddata->id}}">
                                                    <div class="card-body ">
                                                        <div class="d-flex align-items-center justify-content-between mb-3 ">
                                                            <div class="d-flex align-items-center "> 
                                                             @if($completeddata->priority=='low')
                                                                  <span class="badge bg-danger badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                              @elseif($completeddata->priority=='high')
                                                                  <span class="badge bg-success badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                              @else
                                                                  <span class="badge bg-warning badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                                @endif
                                                            </div>
                                                           @canany(['task_write','task_all'])
                                                            <a href="#" class="me-2 edit-btn" data-bs-toggle="modal" data-bs-target="#edit_task" 
                                                              data-id="{{$completeddata->id}}" 
                                                              data-title="{{$completeddata->title}}"
                                                              data-date="{{$completeddata->due_date}}"
                                                              data-status="{{$completeddata->status}}"
                                                              data-description = "{{$completeddata->description}}"
                                                              data-priority="{{$completeddata->priority}}"
                                                              data-project="{{$projects->id}}"
                                                             data-file="{{ implode(',', (array) $completeddata->file_name) }}"    
                                                             data-member="{{ $completeddata->taskMembers->pluck('id') }}"
                                                            ><i class="ti ti-edit"></i>
                                                            </a>
                                                          @endcanany
                                                            @canany(['task_delete','task_all'])
                                                            <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                            data-id="{{$completeddata->id}}"
                                                            ><i class="ti ti-trash"></i></a>
                                                          @endcanany
                                                        </div>
                                                        <div class="mb-2 ">
                                                            <h6 class="d-flex align-items-center ">{{$completeddata->title}} </h6>
                                                        </div>
                                                       
                                                        <p class="fw-medium mb-0 ">Due on : <span class="text-gray-9 "> {{$completeddata->due_date}}</span></p>
                                                        <div class="d-flex align-items-center justify-content-between border-top pt-2 mt-2 ">
                                                          
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                      
                                 
                                          
                                          @empty
                                                <div class="kanban-drag-wrap">

                                                    <!-- The Empty State Message -->
                                                    <div class="text-center p-4 bg-white rounded border border-dashed">
                                                        <i class="ti ti-clipboard-x fs-1 text-muted mb-2"></i>
                                                        <h6 class="text-dark">No data available</h6>
                                                        <p class="small text-muted">There are currently no tasks on hold.</p>
                                                      
                                                        <a href="#" class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#add_task">
                                                            <i class="ti ti-plus me-1"></i>Add New Task
                                                        </a>
                                                     
                                                    </div>
                                                </div>
                                                
                                            @endforelse
                                       
                                            <div class="pt-2 ">
                                            <a href="#" class="btn btn-white border border-dashed d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#add_task"  data-status="onhold">
                                                <i class="ti ti-plus me-1"></i>Add New Task
                                            </a>
                                        </div>
                                    
                                    </div>
                                        </div>
                            </div>
                            <!-- onhold end -->

                                     <!-- completed card inde start -->
                                         <div class="p-3 rounded bg-transparent-secondary w-100 me-3 ">
                                        <!-- status ne static aki -->
                                         <div class="bg-white p-2 rounded mb-2 ">
                                            <div class="d-flex align-items-center justify-content-between ">
                                                <div class="d-flex align-items-center ">
                                                    <span class="bg-soft-success p-1 d-flex rounded-circle me-2 "><span class="bg-success rounded-circle d-block p-1 "></span></span>
                                                    <h5 class="me-2 ">Completed</h5>
                                                    <span class="badge bg-light rounded-pill ">{{$completed->count()}}</span>
                                                </div>
                                              
                                            </div>
                                        </div>
                                         
                                        <div class="kanban-drag-wrap status_data " data-status="completed">
                                               

                                                    @forelse($completed as $completeddata)
                                                        <!-- Each Task Card -->
                                                      <div>
                                                <div class="card kanban-card task  mb-2 " value="{{$completeddata->id}}">
                                                    <div class="card-body ">
                                                        <div class="d-flex align-items-center justify-content-between mb-3 ">
                                                            <div class="d-flex align-items-center ">
                                                            @if($completeddata->priority=='low')
                                                                  <span class="badge bg-danger badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                              @elseif($completeddata->priority=='high')
                                                                  <span class="badge bg-success badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                              @else
                                                                  <span class="badge bg-warning badge-xs d-flex align-items-center justify-content-center "><i class="fas fa-circle fs-6 me-1 "></i>{{$completeddata->priority}}</span>
                                                                @endif
                                                            </div>
                                                               @canany(['task_write','task_all'])
                                                               <a href="#" class="me-2 edit-btn" data-bs-toggle="modal" data-bs-target="#edit_task" 
                                                                data-id="{{$completeddata->id}}" 
                                                                data-title="{{$completeddata->title}}"
                                                                data-date="{{$completeddata->due_date}}"
                                                                data-status="{{$completeddata->status}}"
                                                                data-description = "{{$completeddata->description}}"
                                                                data-priority="{{$completeddata->priority}}"
                                                                data-project="{{$projects->id}}"
                                                                data-file="{{ implode(',', (array) $completeddata->file_name) }}"    
                                                                data-member="{{ $completeddata->taskMembers->pluck('id') }}"
                                                                ><i class="ti ti-edit"></i></a>
                                                               @endcanany
                                                               @canany(['task_delete','task_all'])
                                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                                    data-id="{{$completeddata->id}}"
                                                                    ><i class="ti ti-trash"></i></a>
                                                                @endcanany
                                                               
                                                        </div>
                                                        <div class="mb-2 ">
                                                            <h6 class="d-flex align-items-center ">{{$completeddata->title}} </h6>
                                                        </div>
                                                       
                                                        <p class="fw-medium mb-0 ">Due on : <span class="text-gray-9 "> {{$completeddata->due_date}}</span></p>
                                                        <div class="d-flex align-items-center justify-content-between border-top pt-2 mt-2 ">
                                                          
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                      
                                 
                                          
                                          @empty
                                      
                                                <div class="kanban-drag-wrap">
                                                    <!-- The Empty State Message -->
                                                    <div class="text-center p-4 bg-white rounded border border-dashed">
                                                        <i class="ti ti-clipboard-x fs-1 text-muted mb-2"></i>
                                                        <h6 class="text-dark">No data available</h6>
                                                        <p class="small text-muted">There are currently no tasks on hold.</p>
                                                     
                                                        <a href="#" class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#add_task">
                                                            <i class="ti ti-plus me-1"></i>Add New Task
                                                        </a>
                                                   
                                                    </div>
                                                </div>
                                                
                                            @endforelse
                                          
                                            <div class="pt-2 ">
                                            <a href="#" class="btn btn-white border border-dashed d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#add_task" data-status="completed">
                                                <i class="ti ti-plus me-1"></i>Add New Task
                                            </a>
                                        </div>

                                    </div>
                                        </div>
                                      </div>
                                    <!-- complete card inde end -->
                                 
                            </div>
                             
                            </div>
                         
                        </div>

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
                                <div class="col-md-6 d-none">
                                    <div class="mb-3">
                                        <label class="form-label">Project <span class="text-danger">*</span></label>
                                        <select class="select @error('project_id') is-invalid @enderror " name="project_id" id="project_select">

                                            <option value="{{$projects->id}} " >{{$projects->project_name}} </option>
                                           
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
                                           @foreach($members as $member)
                                            <option value="{{$member->id}}">{{$member->name}}</option>
                                           @endforeach
                                         </select>
                                         @error('members','postAddBag')
                                         <div class="alert alert-danger">{{$message}}</div>
                                         @enderror
                                    </div>
                                </div>


                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger">*</span></label>
                                        <select id="modalStatusSelect" class="select @error('status') is-invalid @enderror" name="status">
                                                <option value="">Select</option>
                                                <   @foreach(App\Enum\TaskStatus::cases() as $status)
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
                            <button type="submit" class="btn btn-primary">Add New Task</button>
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
                                    <div class="col-md-6 d-none">
                                        <div class="mb-3">
                                            <label class="form-label">Project <span class="text-danger">*</span></label>
                                            <select class="select @error('project_id') is-invalid @enderror" name="project_id" id="project_selects" value="{{old('project_id')}}">
                                                <option>Select</option>
                                                
                                                <option value="{{$projects->id}}" >{{$projects->project_name}} </option>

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
                                                    @foreach($members as $member)
                                                <option value="{{$member->id}}">{{$member->name}}</option>
                                                @endforeach>
                                                </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label">Status <span class="text-danger">*</span></label>
                                            <select class="select @error('status') is-invalid @enderror" name="status" id="st" value="{{old('status')}}">
                                                <option>Select</option>
                                                <option value="inprogress">Inprogress</option>
                                                <option value="completed">Completed</option>
                                                <option value="pending">Pending</option>
                                                <option value="onhold">Onhold</option>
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
                                                <option value="high">High</option>
                                                <option value="medium">Medium</option>
                                                <option value="low">Low</option>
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
                                <button type="submit" class="btn btn-primary">Add New Task</button>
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
</script>
@endif

<script>
    $(document).on('click','.edit-btn',function(){

    const id = $(this).data('id');
    const title = $(this).data('title');
    const date = $(this).data('date');
    const project = $(this).data('project');
    const description= $(this).data('description');

    const status = $(this).data('status');
    const priority = $(this).data('priority');
   const members = $(this).data('member');
    const file = $(this).data('file');

    const $form =$('#TaskEdit');
     $form.attr('action', `/tasks/${id}`);

      $('#tas_id').val(id);
      $('#titlename').val(title);
      $('#duedate').val(date);
      $('#des').val(description);
      $('#filename').val();


       $('#priority').val(priority).trigger('change');
       $('#st').val(status).trigger('change');
      $('#members_selects').val(members).trigger('change');
       $('#project_selects').val(project).trigger('change');

    })
</script>
<script>
    $(document).ready(function(){
        $('#delete_modal').on('show.bs.modal', function (event){
            const button = $(event.relatedTarget);
            const id = button.data('id');
            $('#deleteTasks').attr('action', '/tasks/' + id);
            $('#de_id').val(id);
        });

    });
</script>
<!-- Excel Export Library -->
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>


<script>
    function exportToExcel() {
    const data = [];

    data.push(["Task Title", "Status", "Priority", "Due Date"]);
    document.querySelectorAll('.kanban-card').forEach(card => {
        const title = card.querySelector('h6')?.innerText.trim();
        const status = card.closest('.task-list')?.dataset.status;
        const priority = card.querySelector('.badge-xs')?.innerText.trim();
        const dueDate = card.querySelector('.text-gray-9')?.innerText.trim();
        
        data.push([title, status, priority, dueDate]);
    });
    const ws = XLSX.utils.aoa_to_sheet(data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Project Status")
    XLSX.writeFile(wb, "Project_Status_Report.xlsx");
}

</script>








<script>
// $(document).ready(function(){

//         $(document).on('click', '.kanban-card', function(e) {
//         const taskId = $(this).find('.task_id').data('id');
//         const status = $(this).data('status');
//         $('.kanban-drag-wrap').
//         alert(status);

//         alert(taskId);
      
//         $.ajax({
//             url: "{{ route('tasks.update.status') }}",
//             type: "POST",
//             data: {
//                 _token: "{{ csrf_token() }}", 
//                 taskId: taskId,
//                 status: status, 
//             },
//             success: function (response) {
//                 console.log('Status updated successfully:', response);
//             },
//             error: function (xhr, status, error) {
//                 console.error('Error:', error);
//             }
//         });
//     });
// });

</script>

<script>
  
    $(function() {
        $(".task").draggable({
            revert: "invalid",
            cursor: "move"
        });
        $(".status_data").droppable({
            accept: ".task",
            drop: function(event, ui) {
                var taskId = ui.draggable.attr("value");
                var newStatus = $(this).attr("data-status");
                $.ajax({
                    url: "{{ route('tasks.update.status') }}",
                    type: 'POST',
                    data: { 
                    status: newStatus, 
                    task_id: taskId,
                    _token: "{{ csrf_token() }}" 
                    },
                    dataType: 'json',
                    success: function(response) {
                        location.reload();
                    }
                    
                    
                });
            }
        });
    });

</script>

<script>
$(document).ready(function() {
  $('#add_task').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); 
    var status = button.data('status'); 
    
 
    $('#modalStatusSelect').val(status).trigger('change');
});

});

</script>


@endsection