@extends('layouts/master')

@section('title', ' Attendence-Admin')
<link rel="icon" href="{{asset('assets/img/favicon.png')}}" type="image/x-icon">
@section('content')

    <div class="content">

                <!-- Breadcrumb -->
                <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Attendance Admin</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="index.html"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Employee
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Attendance Admin</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                      <div class="me-2 mb-2">
                            <button onclick="exportTable()" class="btn btn-primary mt-1 ms-1">Export Excel</button>
                            <!-- <button onclick="exportPDF()" class="btn btn-primary mt-1 ms-1">Export Pdf</button> -->
                        </div>
                        <div class="mb-2">
                            <a href="#" class="btn btn-primary d-flex align-items-center" data-bs-target="#attendance_report" data-bs-toggle="modal"><i
									class="ti ti-file-analytics me-2"></i>Report</a>
                        </div>
                        <div class="ms-2 head-icons">
                            <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
								<i class="ti ti-chevrons-up"></i>
							</a>
                        </div>
                    </div>
                </div>
                <!-- /Breadcrumb -->

                <div class="card border-0">
                    <div class="card-body">
                        <div class="row align-items-center mb-4">
                            <div class="col-md-5">
                                <div class="mb-3 mb-md-0">
                                    <h4 class="mb-1">Attendance Details Today</h4>
                                    <p>Data from the 800+ total no of employees</p>
                                </div>
                            </div>
                          
                        </div>
                        <div class="border rounded">
                            <div class="row gx-0">
                                <div class="col-md col-sm-4 border-end">
                                    <div class="p-3">
                                        <span class="fw-medium mb-1 d-block">Present</span>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5>{{$presentData}}</h5>
                                            <span class="badge badge-success d-inline-flex align-items-center">
												<i class="ti ti-arrow-wave-right-down me-1"></i>
											
											</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md col-sm-4 border-end">
                                    <div class="p-3">
                                        <span class="fw-medium mb-1 d-block">Late Login</span>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5></h5>
                                            <span class="badge badge-danger d-inline-flex align-items-center">
												<i class="ti ti-arrow-wave-right-down me-1"></i>
												
											</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md col-sm-4 border-end">
                                    <div class="p-3">
                                        <span class="fw-medium mb-1 d-block">Uninformed</span>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5>15</h5>
                                            <span class="badge badge-danger d-inline-flex align-items-center">
												<i class="ti ti-arrow-wave-right-down me-1"></i>
												-12%
											</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md col-sm-4 border-end">
                                    <div class="p-3">
                                        <span class="fw-medium mb-1 d-block">Permisson</span>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5>03</h5>
                                            <span class="badge badge-success d-inline-flex align-items-center">
												<i class="ti ti-arrow-wave-right-down me-1"></i>
												+1%
											</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md col-sm-4">
                                    <div class="p-3">
                                        <span class="fw-medium mb-1 d-block">Absent</span>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5>{{$absentdata}}</h5>
                                            <span class="badge badge-danger d-inline-flex align-items-center">
												<i class="ti ti-arrow-wave-right-down me-1"></i>
												
											</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                        <h5>Admin Attendance</h5>
                        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">

                            <div class="me-3">
                                <div class="input-icon-end position-relative">
                                    <input type="text" class="form-control date-range bookingrange" placeholder="dd/mm/yyyy - dd/mm/yyyy">
                                    <span class="input-icon-addon">
											<i class="ti ti-chevron-down"></i>
										</span>
                                </div>
                            </div>
                            <div class="dropdown me-3">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
									Department
								</a>
                                <ul class="dropdown-menu  dropdown-menu-end p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Finance</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Application
											Development</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">IT Management</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="dropdown me-3">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
									Select Status
								</a>
                                <ul class="dropdown-menu  dropdown-menu-end p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Present</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Absent</a>
                                    </li>
                                </ul>
                            </div>
                           
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="custom-datatable-filter table-responsive">
                        
                            <table class="table datatable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Employee Name</th>
                                        <th>Role name</th>
                                        <th>Date</th>
                                        <th>Check In (time)</th>
                                        <th>Check Out (time)</th>
                                        <th>Department</th>
                                    </tr>
                                </thead>
                                @foreach($datas as $data)
                                <tbody>
                                    <tr> 
                                        <td>
                                            <h5> {{$data->name ?? 'Absent' }}</h5>
                                        </td>
                                        <td>
                                           
                                            <span class="badge badge-info d-inline-flex align-items-center badge-xs"> {{$data->display_name ?? 'N/A'}}</span>
                                        </td>
                                        <td>
                                            @if($data->date)
                                              <h6 class="text-bold text-success"> {{ $data->date }}</h6> 
                                            @else
                                                <span class="text-danger text-bold">Absent</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->check_in)
                                        <span class="text-dark fw-medium">{{ date('h:i A', strtotime($data->check_in)) }}</span>
                                            @else
                                           <p class="text-muted">N/A</p>
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->check_out)
                                             <span class="text-dark fw-medium">{{ date('h:i A', strtotime($data->check_out)) }}</span>
                                            @else
                                            <p class="text-muted">N/A</p>
                                            @endif
                                        </td>
                                        <td>
                                        @if($data->department_name)
                                            <span class="badge bg-soft-primary text-primary px-2 py-1" style="background-color: #eef2ff; color: #4e73df;">
                                                {{ $data->department_name }}
                                            </span>
                                        @else
                                            <span class="text-muted small italic">Unassigned</span>
                                        @endif
                                    </td>
                                    </tr>
                                    
                                </tbody>
                                @endforeach
                            </table>
                        </div>
                    </div>
                </div>

            </div>
 <!-- Attendance Report -->
        <!-- <div class="modal fade" id="attendance_report">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Attendance</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
                    </div>
                    <div class="modal-body">
                        <div class="card shadow-none bg-transparent-light">
                            <div class="card-body pb-1">
                                <div class="row align-items-center">
                                    <div class="col-lg-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <span class="avatar avatar-sm avatar-rounded flex-shrink-0 me-2">
												<img src="{{asset('assets/img/profiles/avatar-02.jpg')}}" alt="Img">
											</span>
                                            <div>
                                                <h6 class="fw-medium">Anthony Lewis</h6>
                                                <span>UI/UX Team</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <div class="mb-3 text-sm-end">
                                                    <span>Date</span>
                                                    <p class="text-gray-9 fw-medium">15 Apr 2025</p>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="mb-3 text-sm-end">
                                                    <span>Punch in at</span>
                                                    <p class="text-gray-9 fw-medium">09:00 AM</p>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="mb-3 text-sm-end">
                                                    <span>Punch out at</span>
                                                    <p class="text-gray-9 fw-medium">06:45 PM</p>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="mb-3 text-sm-end">
                                                    <span>Status</span>
                                                    <p class="text-gray-9 fw-medium">Present</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card shadow-none border mb-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-3">
                                        <div class="mb-4">
                                            <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-dark-transparent me-1"></i>Total Working hours</p>
                                            <h3>12h 36m</h3>
                                        </div>
                                    </div>
                                    <div class="col-xl-3">
                                        <div class="mb-4">
                                            <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-success me-1"></i>Productive Hours
                                            </p>
                                            <h3>08h 36m</h3>
                                        </div>
                                    </div>
                                    <div class="col-xl-3">
                                        <div class="mb-4">
                                            <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-warning me-1"></i>Break hours</p>
                                            <h3>22m 15s</h3>
                                        </div>
                                    </div>
                                    <div class="col-xl-3">
                                        <div class="mb-4">
                                            <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-info me-1"></i>Overtime</p>
                                            <h3>02h 15m</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8 mx-auto">
                                        <div class="progress bg-transparent-dark mb-3" style="height: 24px;">
                                            <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 18%;"></div>
                                            <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 5%;"></div>
                                            <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 28%;"></div>
                                            <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 17%;"></div>
                                            <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 22%;"></div>
                                            <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 5%;"></div>
                                            <div class="progress-bar bg-info rounded me-2" role="progressbar" style="width: 3%;"></div>
                                            <div class="progress-bar bg-info rounded" role="progressbar" style="width: 2%;"></div>
                                        </div>

                                    </div>
                                    <div class="co-md-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="fs-10">06:00</span>
                                            <span class="fs-10">07:00</span>
                                            <span class="fs-10">08:00</span>
                                            <span class="fs-10">09:00</span>
                                            <span class="fs-10">10:00</span>
                                            <span class="fs-10">11:00</span>
                                            <span class="fs-10">12:00</span>
                                            <span class="fs-10">01:00</span>
                                            <span class="fs-10">02:00</span>
                                            <span class="fs-10">03:00</span>
                                            <span class="fs-10">04:00</span>
                                            <span class="fs-10">05:00</span>
                                            <span class="fs-10">06:00</span>
                                            <span class="fs-10">07:00</span>
                                            <span class="fs-10">08:00</span>
                                            <span class="fs-10">09:00</span>
                                            <span class="fs-10">10:00</span>
                                            <span class="fs-10">11:00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
<!-- /Attendance Report -->


<script>

    //excel export
function exportTable() {
    let table = document.querySelector('.datatable').outerHTML;
    let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(table);
    let a = document.createElement('a');
    a.href = url;
    a.download = 'Attendance_Employees_Reports.xls';
    a.click();
}
</script>
<script>
 

</script>
@endsection