@extends('layouts/master')

@section('title', ' Holiday-Management')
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
                        <h2 class="mb-1">Holidays</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="index.html"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Employee
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Holidays</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                    @canany(['holiday_create','holiday_all'])
                        <div class="mb-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_holiday" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Holiday</a>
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


                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                        <h5>Holidays List</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="custom-datatable-filter table-responsive">
                          @canany(['holiday_export','holiday_al'])
                            <button onclick="exportTable()" class="btn btn-primary mt-1 ms-1">Export Excel</button>
                            <!-- <button onclick="exportPDF()" class="btn btn-primary mt-1">Export Pdf</button> -->
                           @endcanany
                           @canany(['holiday_read','holiday_all'])
                            <table class="table datatable serial">
                                <thead class="thead-light">
                                    <tr>
                                       
                                        
                                        <th>Serial Number</th>
                                        <th>Title</th>
                                        <th>Date</th>
                                        <th>End Date</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>
                                        
                                            Action
                                       
                                        </th>
                                    </tr>
                                </thead>
                                 <tbody>
                                    @foreach($holidays as $holiday)
                                    <tr>
                                         <td>{{ $loop->iteration}}</td>
                                        <td>
                                            <h6 class="fw-medium"><a href="#">{{$holiday->title}}</a></h6>
                                        </td>
                                     <td>{{ $holiday->holiday_date ?? 'N/A' }}</td>

                                      <td>
                                        {{ $holiday->end_date ?? 'N/A' }}
                                    </td>

                                        <td>{{$holiday->description}}</td>
                                        <td>
                                           
                                              <span class="badge {{ ($holiday->status->value ?? $dept->status) == 'active' ? 'badge-success' : 'badge-danger' }} d-inline-flex align-items-center badge-xs">
                                            <i class="ti ti-point-filled me-1"></i>
                                            {{ $holiday->status->value ?? $holiday->status }}
                                        </span>
                                        </td>
                                        <td>
                                            <div class="action-icon d-inline-flex">
                                              @canany(['holiday_write','holiday_all'])
                                                <a href="#" class="me-2" data-bs-toggle="modal" data-bs-target="#edit_holiday"
                                                data-id="{{$holiday->id}}"
                                                data-title = "{{$holiday->title}}"
                                                data-holiday_date ="{{$holiday->holiday_date}}"
                                                data-end_date = "{{$holiday->end_date}}"
                                                data-description = "{{$holiday->description}}"
                                                data-status = "{{$holiday->status}}">
                                                <i class="ti ti-edit"></i></a>
                                           @endcanany
                                           @canany(['holiday_delete','holiday_all'])
                                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" data-id="{{$holiday->id}}"><i class="ti ti-trash"></i></a>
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

            </div>


      <!-- Add Plan -->
        <div class="modal fade" id="add_holiday">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Holiday</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
                    <form action="{{route('holidays.store')}}" method="POST">
                        @csrf
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Title <span class="text-danger"> *</span></label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title"> 
                                        @error('title', 'HolidayAddBag')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Start Date <span class="text-danger"> *</span></label>
                                        <div class="input-icon-end position-relative">
                                            <input type="date" class="form-control @error('holiday_date') is-invalid @enderror " placeholder="dd/mm/yyyy" name="holiday_date" id="startDate">
                                          @error('holiday_date', 'HolidayAddBag')
                                          <div class="alert alert-danger">{{ $message }}</div>
                                          @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">End Date </label>
                                        <div class="input-icon-end position-relative">
                                            <input type="date" class="form-control @error('end_date') is-invalid @enderror " placeholder="dd/mm/yyyy" name="end_date" id="endDate">
                                             @error('end_date', 'HolidayAddBag')
                                             <div class="alert alert-danger"></div>
                                             @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Description <span class="text-danger"> *</span></label>
                                        <textarea class="form-control @error('description') is-invadid @enderror" rows="3" name="description"></textarea>
                                        @error('description', 'HolidayAddBag')
                                        <div class="alert alert-danger">{{ $message }} </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger"> *</span></label>
                                        <select class="select form-control @error('status') is-invalid @enderror" name="status">
                                            	<option>Select</option>
                                          @foreach(App\Enum\StatusData::cases() as $status)
                                    <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                    @endforeach
                                        </select>
                                        @error('status', 'HolidayAddBag')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="createHoliday">Add Holiday</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
      <!-- /Add Plan -->

<!-- Edit Plan -->
        <div class="modal fade" id="edit_holiday">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Holiday</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
                    <form action="{{route('holidays.update','$holiday->id')}}" method="POST" id="holidayedit">
                        @csrf
                        @method('put')
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <input type="hidden" name="id" id="holi_id">
                                        <label class="form-label">Title</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror"  name="title"  id="titleid" value="{{  old('title') }}" >  
                                        @error('title','HolidayEditBag')
                                        <div class="alert alert-danger">{{ $message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Start Date</label>
                                        <div class="input-icon-end position-relative">
                                            <input type="date" class="form-control @error('holiday_date') is-invalid @enderror"  name="holiday_date" id="holidate" value="{{old('holiday_date') }}">
                                            @error('holiday_date','HolidayEditBag')
                                          <div class="alert alert-danger">{{ $message}}</div>
                                          @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">End Date</label>
                                        <div class="input-icon-end position-relative">
                                            <input type="date" class="form-control @error('end_date') is-invalid @enderror"  name="end_date" id="enddate" value="{{old('end_date')}}">
                                          @error('end_date','HolidayEditBag')
                                          <div class="alert alert-danger">{{$message}}</div>
                                          @enderror
                                        </div>
                                    </div>
         
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" rows="3" name="description" id="des" value="{{old('description')}}"></textarea>
                                        @error('description','HolidayEditBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                          <select class="select @error('status') is-invalid @enderror" name="status" id="st" value="{{old('status')}}">
											 @foreach(App\Enum\StatusData::cases() as $status)
                                    <option value="{{ $status->value }}">{{ ucfirst($status->name) }}</option>
                                    @endforeach
										</select>
                                        @error('status','HolidayEditBag')
                                        <div class="alert alert-danger">{{$message}}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="updateHoliday">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
 <!-- /Edit Plan -->

        <!-- Delete Modal -->
        <div class="modal fade" id="delete_modal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <form action="{{route('holidays.destroy','$holiday->id')}}" method="post" id="delholiday">
                            @csrf
                            @method('delete')
                        <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                              <input type="hidden" name="id" id="de_id">
							<i class="ti ti-trash-x fs-36"></i>
						</span>
                        <h4 class="mb-1">Confirm Delete</h4>
                        <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.</p>
                        <div class="d-flex justify-content-center">
                            <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                          
                            <button type="submit"class="btn btn-danger">Yes, Delete</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Delete Modal -->



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<script>

       $(document).ready(function(){
       $('#updateHoliday').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });

</script>
<script>

       $(document).ready(function(){
       $('#createHoliday').click(function(e){
        $(this).prop('disabled', true);
        $(this).closest('form').submit();
    });
  });

</script>

<script>
    $(document).ready(function() {
    $('#edit_holiday').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); 
    
        var id = button.data('id');
        var title = button.data('title');
        var description = button.data('description');
        var status = button.data('status');
        var holiday = button.data('holiday_date');
        var endday  = button.data('end_date');
        const $form = $('#holidayedit');
        $form.attr('action',`holidays/${id}`);

        $('#holi_id').val(id);
        $('#titleid').val(title);
        $('#des').val(description);
        $('input[name="holiday_date"]').val(holiday);
        $('input[name="end_date"]').val(endday);
        $('#st').val(status).trigger('change');
    });
});
</script>
<script>
    $(document).ready(function() {
    $('#delete_modal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const id = button.data('id');   
         $('#delholiday').attr('action', '/holidays/' + id);
       
        $('#de_id').val(id);
       

       
       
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
    a.download = 'Holiday.xls';
    a.click();
}
</script>

<script>
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');

    startDateInput.addEventListener('change', function() {
        if (this.value) {
            endDateInput.min = this.value;
        }
    });
</script>
<!-- 

<script>
 @if($errors->hasAny(['title','description','holiday_date','end_date','status']))
        window.onload = function () {
        $('#add_holiday').modal('show');
    }
 @endif
</script> -->


 @if ($errors->hasBag('HolidayAddBag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('add_holiday');
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
@endif

 @if ($errors->hasBag('HolidayEditBag'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('edit_holiday');
        if (modalElement) {
            const modalInstance = new bootstrap.Modal(modalElement);
            modalInstance.show();
        }
    });
</script>
 @endif
@endsection
