@extends('layouts/master')

@section('title', ' Designation')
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
                        <h2 class="mb-1">Designations</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="index.html"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Employee
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Designations</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                   @canany(['designation_create','designation_all'])
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_designation" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Designation</a>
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
                        <h5>Designation List</h5>
                        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                            <div class="dropdown me-3">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
									Department
								</a>
                                <ul class="dropdown-menu  dropdown-menu-end p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Finance</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Application Development</a>
                                    </li>
                                </ul>
                            </div>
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
              
                    <div class="card-body p-0">
                        <div class="custom-datatable-filter table-responsive">
                         @canany(['designation_export','designation_all'])
                             <button onclick="exportTable()" class="btn btn-primary mt-1 ms-1">Export Excel</button>
                             @endcanany
                             <!-- <button onclick="exportPDF()" class="btn btn-primary mt-1 ">Export Pdf</button> -->
                              @canany(['designation_read','designation_all'])
                               <table class="table datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="no-sort">
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox" id="select-all">
                                            </div>
                                        </th>
                                        <th>Serial Number</th>
                                        <th>Designation </th>
                                        <th>Department</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>
                                         @canany(['designation_write','designation_delete','designation_all'])
                                            Action
                                            @endcanany
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                  @foreach($designations as $des)
                                    <tr>
                                        <td>
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="checkbox">
                                            </div>
                                        </td>
                                        <td>{{$loop->iteration}}</td>
                                        <td>

                                            <h6 class="fw-medium fs-14 text-dark">{{$des->designation_name}}</h6>


                                        </td>
                                        <td>
                                          {{ $des->department?->department_name  }}

                                         </td>
                                        <td>
                                          {{$des->description}}
                                        </td>
                                        <td>
                                               <span class="badge {{ ($des->status->value ?? $dept->status) == 'active' ? 'badge-success' : 'badge-danger' }} d-inline-flex align-items-center badge-xs">
                                            <i class="ti ti-point-filled me-1"></i>
                                            {{ $des->status->value ?? $des->status }}
                                        </span>
                                        </td>
                                        <td>
                                      
                                        <div class="action-icon d-inline-flex">
                                        @canany(['designation_write','designation_all'])
                                        <a href="#" class="me-2" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#edit_designation"
                                        data-id="{{$des->id}}"
                                        data-designation_name="{{$des->designation_name}}"
                                       data-description="{{$des->description}}"
                                        data-status="{{$des->status}}"
                                        data-department_id="{{$des->department_id}}">
                                        <i class="ti ti-edit"></i>
                                        </a>
                                         @endcanany
                                           @canany(['designation_delete','designation_all'])
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"  data-id="{{$des->id}}"><i class="ti ti-trash"></i></a>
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


  <!-- Add Designation -->
        <div class="modal fade" id="add_designation">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Designation</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
                    <form action="{{route('designations.store')}}" method="post">
                        @csrf
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Designation Name <span class="text-danger"> *</span></label>
                                        <input type="text" class="form-control @error('designation_name') is-invalid @enderror"  name="designation_name" >
                                        @error('designation_name','designationbag')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label ">Description <span class="text-danger"> *</span></label>
                                        <input type="text" class="form-control @error('designation_name') is-invalid @enderror" name="description">
                                        @error('designation_name','designationbag')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger"> *</span></label>
                                        <select class="select @error('status') is-invalid @enderror" name="status" >
											<option >Select</option>
											 @foreach(App\Enum\StatusData::cases() as $status)
                                    <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                    @endforeach
										</select>
                                        @error('status','designationbag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Department <span class="text-danger"> *</span></label>
                                         <select class="select @error('department_id') is-invalid @enderror" name="department_id" >
                                              <option value="">Select</option>
                                           @foreach($activeDepartments as $dept)
											<option value ="{{$dept->id}}">{{$dept->department_name}}</option>
                                             @endforeach
										</select>
                                       
                                        @error('department_id','designationbag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="createDesignation">Add Designation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Add Designation -->

        <!-- Edit Designation -->
        <div class="modal fade" id="edit_designation">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Designation</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
              <form action="{{route('designations.update', '$designation->id')}}" method="post" id="edit_designation_form">


                        @csrf
                        @method('put')
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                         <input type="hidden" name="id" id="desg_id">
                                        <label class="form-label">Designation Name</label>
                                        <input type="text" class="form-control @error('designation') is-invalid @enderror" name="designation_name" id="desg" value="{{old('designation_name')}}">
                                        @error('designation','designationEditbag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror

                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label"> Description</label>
                                        <input type="text" class="form-control @error('description') is-invalid @enderror" name="description" id="des" value = "{{old('description')}}" >
                                        @error('description','designationEditbag')
                                         <div class="alert alert-danger">{{$message}}</div>
                                         @enderror
                                    </div>
                                </div>
                               <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                     <select class="select @error('status') id-invalid @enderror" name="status" id="st" value="{{old('status')}}">
											<option >Select</option>
											 @foreach(App\Enum\StatusData::cases() as $status)
                                                <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                                @endforeach
										</select>
                                            @error('status','designationEditbag')
                                            <div class="alert alert-danger">{{$message}}</div>
                                            @enderror

                           
                                    </div>
                                </div>
                                <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Department</label>
                                    <select class="select form-control @error('department_id') is-invalid @enderror" id="dept_select" name="department_id">

                                          <option value="">Select</option>
                                       
                                            @foreach($activeDepartments as $dept)
											<option value ="{{$dept->id}}">{{$dept->department_name}}</option>
                                             @endforeach
										</select>
                                      
                                   
                                    @error('department_id','designationEditbag')
                                    <div class="alert alert-danger">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="editDesignation">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Edit Department -->

        <!-- Delete Modal -->
        <div class="modal fade" id="delete_modal">
            <div class="modal-dialog modal-dialog-centered">
                 <form action="{{route('designations.destroy','$designation->id')}}" method="post" id="deldesg" >
                            @csrf 
                            @method('delete')
                <div class="modal-content">
                    <div class="modal-body text-center">
                       
                                <input type="hidden" name="id" id="de_id">

                        <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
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
$(document).ready(function() {
    $('#edit_designation').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); 
        
        var id = button.data('id');
        var name = button.data('designation_name');
        var description = button.data('description');
        var status = button.data('status');
        var deptId = button.data('department_id');

        const $form = $('#edit_designation_form');
        $form.attr('action',`designations/${id}`);

        $('#desg_id').val(id);
        $('#desg').val(name);
        $('#des').val(description);



        $('#st').val(status).trigger("change");
        $('#dept_select').val(deptId).trigger("change");


    
      
      
       
    });

});
$(document).ready(function() {
    $('#delete_modal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const id = button.data('id');
        const $form = $('#deldesg');
        $form.attr('action', `designations/${id}`);

       
        $('#de_id').val(id);
       

       
       
    });
});




    </script>

<script>

       $(document).ready(function(){
       $('#createDesignation').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });

</script>
<script>

       $(document).ready(function(){
       $('#editDesignation').click(function(e){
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






 @if ($errors->hasBag('designationbag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modalElement = document.getElementById('add_designation');
        
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
 @endif 





 @if ($errors->hasBag('designationEditbag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modalElement = document.getElementById('edit_designation');
        
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
 @endif 


@endsection