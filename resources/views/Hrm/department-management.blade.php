

@extends('layouts/master')

@section('title', ' Department')
<link rel="icon" href="assets/img/favicon.png" type="image/x-icon">

@section('content')




<!-- for department page -->
    <!-- Custom JS -->
   

 <!-- Page Wrapper -->
    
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
                        <h2 class="mb-1">Departments</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="index.html"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Employee
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Departments</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                        
                        @canany(['department_create','department_all'])
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_department" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Department</a>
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

                <!-- Performance Indicator list -->
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                        <h5>Department List</h5>
                        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                            <div class="dropdown me-3">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
									Status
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
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
									Sort By : Last 7 Days
								</a>
                                <ul class="dropdown-menu  dropdown-menu-end p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Recently Added</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Ascending</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Desending</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Last Month</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Last 7 Days</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                 
                     <div class="card-body ">
                      
                        <div class="custom-datatable-filter table-responsive">
                            @canany(['department_export','department_all'])
                         <button onclick="exportTable()" class="btn btn-primary mt-1 ms-1">Export Excel</button>
                         @endcan
                          <!-- <button onclick="exportPDF()" class="btn btn-primary mt-1 ">Export Pdf</button> -->
                        @canany(['department_read','department_all'])
                       <table class="table datatable"
                             data-show-export="true">
                                <thead class="thead-light" id="table-pdf">
                                    <tr>
                                        <th class="no-sort">
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox" id="select-all">
                                            </div>
                                        </th>
                                        <th>Serial Number</th>
                                        <th>Department </th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>
                                          @canany(['department_write','department_delete','department_all'])
                                            Actions
                                          @endcanany
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                     @foreach($departments as $dept)
                                    <tr>
                                        <td>
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox">
                                            </div>
                                        </td>
                                        <td>{{$loop->iteration}}</td>
                                        <td>

                                            <h6 class="fw-medium"><a href="#">{{$dept->department_name}}</a></h6>


                                        </td>
                                        <td>
                                           {{$dept->description}}
                                        </td>
                                        <td>
                                        <span class="badge {{ ($dept->status->value ?? $dept->status) == 'active' ? 'badge-success' : 'badge-danger' }} d-inline-flex align-items-center badge-xs">
                                            <i class="ti ti-point-filled me-1"></i>
                                            {{ $dept->status->value ?? $dept->status }}
                                        </span>


                                        </td>
                                        <td>
                                            
                                            <div class="action-icon d-inline-flex">
                                               @canany(['department_write','department_all'])
                                               <a href="#" 
                                                    class="me-2" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#edit_department"
                                                    data-id="{{$dept->id}}" 
                                                    data-department_name="{{$dept->department_name}}"
                                                    data-description="{{$dept->description}}" 
                                                    data-status="{{$dept->status}}">
                                                    <i class="ti ti-edit"></i>
                                                </a>

                                                @endcanany
                                      
                                                  @canany(['department_delete','department_all'])
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal" data-id="{{$dept->id}}"><i class="ti ti-trash"></i></a>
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
                <!-- /Performance Indicator list -->
     </div>
           <!-- Add Department -->
        <div class="modal fade" id="add_department">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Department</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
                    <form action="{{route('departments.store')}}" method="post">
                        @csrf
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name <span class="text-danger"> *</span></label>
                                        <input type="text" class="form-control @error('department_name') is-invalid @enderror" name="department_name">
                                        @error('department_name','departmentbag')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                         @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description <span class="text-danger"> *</span></label>
                                        <input type="text" class="form-control @error('description') is-invalid @enderror" name="description">
                                         @error('description','departmentbag')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                         @enderror

                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger"> *</span></label>
                                        <select class="select form-control @error('status') is-invalid @enderror" name="status" >
											@foreach(App\Enum\StatusData::cases() as $status)
                                    <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                   @endforeach
										</select>
                                        @error('status','departmentbag')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="createDepartment">Add Department</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Add Department -->

        <!-- Edit Department -->
        <div class="modal fade" id="edit_department">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Department</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
                    <form action="{{route('departments.update', '$department->id')}}" method="post" id="editdept">
                        @csrf
                        @method('put')
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                         <input type="hidden" name="id" id="dept_id" >
                                        <label class="form-label">Department Name</label>
                                       <input type="text" class="form-control @error('department_name') is-invalid @enderror" name="department_name" id="deptname" value="{{ old('department_name') }}">
                                          @error('department_name', 'departmenteditbag')
                                          <div class="alert alert-danger">{{ $message }}</div>
                                          @enderror
                                    </div>
                                    <div class="mb-3">  
                                        <label class="form-label">Description</label>
                                      <input type="text" class="form-control @error('description') is-invalid @enderror" name="description" id="des" value="{{ old('description') }}">
                                      @error('description','departmenteditbag')
                                      <div class="alert alert-danger">{{ $message }}</div>
                                      @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="select @error('status') is-invalid @enderror" name="status" id="st" value="" >
											<option >Select</option>
											 @foreach(App\Enum\StatusData::cases() as $status)
                                    <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                @endforeach
                                         
										</select>
                                        @error('status', 'departmenteditbag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="updateDepartment">Save Department</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Edit Department -->

        <!-- Delete Modal -->
        <div class="modal fade" id="delete_modal">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{route('departments.destroy','$department->id')}}" method="post" id="deldept">
                    @csrf 
                    @method('delete')
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                               <input type="hidden" name="id" id="dept_id">
							<i class="ti ti-trash-x fs-36"></i>
						</span>
                        <h4 class="mb-1">Confirm Delete</h4>
                        <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.</p>
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                           <button type ="submit"  class="btn btn-danger">Yes, Delete</button>
                        </div>
                    </div>
                </div>
              </form>
            </div>
        </div>
        <!-- /Delete Modal -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<script>
    $(document).ready(function(){
    $('#edit_department').on('show.bs.modal', function (event) {
          const button = $(event.relatedTarget);
          const id = button.data('id');
          const name = button.data('department_name');
          const description = button.data('description');
          const status = button.data('status');

          const $form =$('#editdept');
            $form.attr('action', `departments/${id}`);

          $('#dept_id').val(id);
          $('#deptname').val(name);
          $('#des').val(description);

          $('#st').val(status).trigger('change');
});
})
</script>

<script>
    //for delete modal
$(document).ready(function() {
    $('#delete_modal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const id = button.data('id');
        const $form = $('#deldept');
        $form.attr('action', `departments/${id}`);

       
        $('#dept_id').val(id);
       

       
       
    });
});
</script>

 <script>

       $(document).ready(function(){
       $('#updateDepartment').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });

 </script>
 <script>

       $(document).ready(function(){
       $('#createDepartment').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });

 </script>

 <script>
//     //excel export
// function exportTable() {
//     let table = document.querySelector('.datatable').outerHTML;
//     let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(table);
//     let a = document.createElement('a');
//     a.href = url;
//     a.download = 'departments.xls';
//     a.click();
// }
// </script>





 @if ($errors->hasBag('departmentbag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modalElement = document.getElementById('add_department');
        
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
 @endif 




 
  @if ($errors->hasBag('departmenteditbag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modalElement = document.getElementById('edit_department');
        
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
 @endif 

  
@endsection