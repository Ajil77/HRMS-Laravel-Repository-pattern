    <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            
            <!-- Logo -->
            <div class="sidebar-logo">
               
                <a href="" class="logo logo-normal">
					<img src=" <?php echo e(asset('assets/img/logo.svg')); ?>" alt="Logo">
				</a>
              
                <a href="" class="logo-small">
					<img src="" alt="Logo">
				</a>
                <a href="" class="dark-logo">
					<img src="" alt="Logo">
				</a>
            </div>
            <!-- /Logo -->
             <?php
             $employee = Auth::user();
          
             ?>
            <div class="modern-profile p-3 pb-0">
                <div class="text-center rounded bg-light p-3 mb-4 user-profile">
                    <div class="avatar avatar-lg online mb-3">
                        <img src="<?php echo e(asset('assets/img/profiles/avatar-02.jpg')); ?>" alt="Img" class="img-fluid rounded-circle">
                    </div>
                    <h6 class="fs-12 fw-normal mb-1"><?php echo e(Auth::user()->name); ?></h6>
                   
                </div>
                <div class="sidebar-nav mb-3">
                    <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent" role="tablist">
                        <li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
                        <li class="nav-item"><a class="nav-link border-0" href="chat#">Chats</a></li>
                        <li class="nav-item"><a class="nav-link border-0" href="email#">Inbox</a></li>
                    </ul>
                </div>
            </div>
            <div class="sidebar-header p-3 pb-0 pt-2">
                <div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">
                    <div class="avatar avatar-md onlin">
                        <img src="<?php echo e(asset('assets/img/profiles/avatar-02.jpg')); ?>" alt="Img" class="img-fluid rounded-circle">
                    </div>
                    <div class="text-start sidebar-profile-info ms-2">
                        <h6 class="fs-12 fw-normal mb-1"><?php echo e(Auth::user()->name); ?></h6>
                        <p class="fs-10"></p>
                    </div>
                </div>
                <div class="input-group input-group-flat d-inline-flex mb-4">
                    <span class="input-icon-addon">
						<i class="ti ti-search"></i>
					</span>
                    <input type="text" class="form-control" placeholder="Search in HRMS">
                    <span class="input-group-text">
						<kbd>CTRL + / </kbd>
					</span>
                </div>
                <div class="d-flex align-items-center justify-content-between menu-item mb-3">
                    <div class="me-3">
                        <a href="#" class="btn btn-menubar">
							<i class="ti ti-layout-grid-remove"></i>
						</a>
                    </div>
                    <div class="me-3">
                        <a href="#" class="btn btn-menubar position-relative">
							<i class="ti ti-brand-hipchat"></i>
							<span class="badge bg-info rounded-pill d-flex align-items-center justify-content-center header-badge">5</span>
						</a>
                    </div>
                    <div class="me-3 notification-item">
                        <a href="#" class="btn btn-menubar position-relative me-1">
							<i class="ti ti-bell"></i>
							<span class="notification-status-dot"></span>
						</a>
                    </div>
                    <div class="me-0">
                        <a href="#" class="btn btn-menubar">
							<i class="ti ti-message"></i>
						</a>
                    </div>
                </div>
            </div>
           <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title"><span>MAIN MENU</span></li>
                        <li>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="active subdrop">
										<i class="ti ti-smart-home"></i>
										<span>Dashboard</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                     <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('superAdmin')): ?>
                                       <li>
                                            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Admin Dashboard</a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('employee')): ?>
                                        <li>
                                            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Employee Dashboard</a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('HR')): ?>
                                        <li>
                                            <!-- FIXED: Added route and logic -->
                                            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">HR Dashboard</a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Client')): ?>
                                        <li>
                                            <!-- FIXED: Added route and conditional active class -->
                                            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Client Dashboard</a>
                                 </li>
                                            <?php endif; ?>

                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-layout-grid-add"></i><span>Applications</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="" class ="">Chat</a></li>
                                        <li class="submenu submenu-two">
                                            <a href="#">Calls<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="#">Voice Call</a></li>
                                                <li><a href="#">Video Call</a></li>
                                                <li><a href="#">Outgoing Call</a></li>
                                                <li><a href="#">Incoming Call</a></li>
                                                <li><a href="#">Call History</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Calendar</a></li>
                                        <li><a href="#">Email</a></li>
                                        <li><a href="#">To Do</a></li>
                                        <li><a href="#">Notes</a></li>
                                       
                                        <li><a href="#">File Manager</a></li>
                                        <li><a href="#">Kanban</a></li>
                                        <li><a href="#">Invoices</a></li>
                                    </ul>
                                </li>
                               
                            </ul>
                        </li>
                 
                    
                        <li class="menu-title"><span>PROJECTS</span></li>
                        <li>
                            <ul>
                                   <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['client_read','client_create','client_write','client_delete','client_all'])): ?>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-users"></i><span>Clients</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="<?php echo e(route('clients.index')); ?>" class ="<?php echo e(request()->routeIs('clients.index') ? 'active' : ''); ?>">Client Lists</a></li>
                                    </ul>
                                </li>
                                <?php endif; ?>
                               <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['project_read','project_write','project_create','project_delete','project_all','task_create','task_write','task_read','task_delete','task_all'])): ?>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-box"></i><span>Projects</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['project_read','project_write','project_create','project_delete','project_all'])): ?>
                                        <li><a href="<?php echo e(route('projects.index')); ?>" class ="<?php echo e(request()->routeIs('projects.index') ? 'active' : ''); ?>">Project </a></li>
                                    <?php endif; ?>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['task_create','task_write','task_read','task_delete','task_all'])): ?>
                                        <li><a href="<?php echo e(route('tasks.index')); ?>" class ="<?php echo e(request()->routeIs('tasks.index') ? 'active' : ''); ?>"> Task Lists</a></li>
                                    <?php endif; ?>
                                    </ul>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                     
                    
                  
                     
                      
                    
                        <li class="menu-title"><span>HRM</span></li>
                        <li>
                            <ul>
                            
                                <li class="submenu">
                                    <a href="#">
										<i class="ti ti-users"></i><span>Employees</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                       <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['employee_create','employee_read','employee_write','employee_delete','employee_all'])): ?>
                                        <li><a href="<?php echo e(route('employees.index')); ?>"class="<?php echo e(request()->routeIs('employees.index') ? 'active' : ''); ?>">Employee Lists</a></li>
                                       
                                       <?php endif; ?>
                                      
                                        <li><a href="#">Employee Details</a></li>
                                    
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['department_create','department_read','department_write','department_delete','department_all'])): ?>
                                        <li><a href="<?php echo e(route('departments.index')); ?>"class="<?php echo e(request()->routeIs('departments.index') ? 'active' : ''); ?>">Departments</a></li>
                                        <?php endif; ?>
                                      
                                    

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['designation_create','designation_read','designation_write','designation_delete','designation_all'])): ?>
                                          <li><a href="<?php echo e(route('designations.index')); ?>"class="<?php echo e(request()->routeIs('designations.index') ? 'active' : ''); ?>">Designations</a></li>
                                         <?php endif; ?>
                                        <li><a href=""class="">Policies</a></li>
                                    </ul>
                                </li>
                             
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-ticket"></i><span>Tickets</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="" class="">Tickets</a></li>
                                      
                                        <li><a href="" class="">Tickets(admin)</a></li>
                                      
                                        <li><a href="#">Ticket Details</a></li>
                                    </ul>
                                </li>
                                <li>
                                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['holiday_create', 'holiday_read', 'holiday_write', 'holiday_delete', 'holiday_all'])): ?>
                                        <a href="<?php echo e(route('holidays.index')); ?>" 
                                        class="<?php echo e(request()->routeIs('holidays.index') ? 'active' : ''); ?>">
                                            <i class="ti ti-external-link"></i>
                                            <span>Holidays</span>
                                        </a>
                                    <?php endif; ?>

                                  
                                </li>
                                <li class="submenu">
                                  
                                    <a href="javascript:void(0);">
										<i class="ti ti-file-time"></i><span>Attendance</span>
										<span class="menu-arrow"></span>
									</a>
                                      <ul>
                                        <li class="submenu submenu-two">
                                    
                                            <a href="javascript:void(0);">Leaves<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                               
                                             
                                                <li><a href="" class="">Leaves (Admin)</a></li>
                                           
                                                  <li><a href="" class="">Leave (Employee)</a></li>
                                                <li><a href="#">Leave Settings</a></li>
                                            </ul>
                                   
                                        </li>
                                      
                                        <li><a href="<?php echo e(route('attendances.index')); ?>" class="<?php echo e(request()->routeIs('attendances.index') ? 'active' : ''); ?>">Attendance </a></li>
                                     
                                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view-attendance-admin')): ?>
                                        <li><a href="<?php echo e(route('attendances.admin.index')); ?>" class="<?php echo e(request()->routeIs('attendances.admin.index') ? 'active' : ''); ?>">Attendance (admin)</a></li>
                                   <?php endif; ?>
                                   
                                        <li><a href="#">Timesheets</a></li>
                                        <li><a href="#">Shift & Schedule</a></li>
                                        <li><a href="#">Overtime</a></li>
                                    
                                    </ul>
                                  
                                </li>
                                <li>
                                    <a href="" class="">
										<i class="ti ti-bell"></i></i><span>Notifications</span>
									</a>
                                </li>
                                <li>
                                    <a href="#">
										<i class="ti ti-speakerphone"></i><span>Promotion</span>
									</a>
                                </li>
                                <li>
                                    <a href="#">
										<i class="ti ti-external-link"></i><span>Resignation</span>
									</a>
                                </li>
                                <li>
                                
                                    <a href="#">
										<i class="ti ti-circle-x"></i><span>Termination</span>
									</a>
                                 
                                </li>
                            </ul>
                        </li>
                        <li class="menu-title"><span>RECRUITMENT</span></li>
                        <li>
                            <ul>
                                
                                <li>
                                    <a href="<?php echo e(route('jobportals.index')); ?>" class="">
										<i class="ti ti-timeline"></i><span>Jobs</span>
									</a>
                                </li>
                               
                                <li>
                                    <a href="" class="">
                                        
										<i class="ti ti-user-shield"></i><span>Candidates</span>
									</a>
                                </li>
                                
                                <li>
                                    <a href="#">
										<i class="ti ti-ux-circle"></i><span>Referrals</span>
									</a>
                                </li>
                            </ul>
                        </li>
                        
                        <li class="menu-title"><span>FINANCE & ACCOUNTS</span></li>
                        <li>
                            <ul>
                                  
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-shopping-cart-dollar"></i><span>Sales</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="#">Estimates</a></li>
                                        <li><a href="#">Invoices</a></li>
                                        <li><a href="#">Payments</a></li>
                                        <li> <a href="">Expenses</a></li>
                                        <li><a href="#">Provident Fund</a></li>
                                        <li><a href="#">Taxes</a></li>
                                    </ul>
                                </li>
                                
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-file-dollar"></i><span>Accounting</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="#">Categories</a></li>
                                        <li><a href="#">Budgets</a></li>
                                        <li><a href="#">Budget Expenses</a></li>
                                        <li><a href="#">Budget Revenues</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-cash"></i><span>Payroll</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="#">Employee Salary</a></li>
                                        <li><a href="#">Payslip</a></li>
                                        <li><a href="#">Payroll Items</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                       
 
                     
                        <li class="menu-title"><span>ADMINISTRATION</span></li>
                        <li>
                            <ul>
                                
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-cash"></i><span>Assets</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                       
                                        <li><a href="">Assets</a></li>
                                     
                                       <li><a href="=" class="">Asset Users</a></li>
                                    </ul>
                                </li>
                           
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-headset"></i><span>Help & Supports</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="#">Knowledge Base</a></li>
                                        <li><a href="#">Activities</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-user-star"></i><span>User Management</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="#">Users</a></li>
                                        <li><a href="#">Roles & Permissions</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-user-star"></i><span>Reports</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="#">Expense Report</a></li>
                                        <li><a href="#">Invoice Report</a></li>
                                        <li><a href="#">Payment Report</a></li>
                                        <li><a href="#">Project Report</a></li>
                                        <li><a href="#">Task Report</a></li>
                                        <li><a href="#">User Report</a></li>
                                        <li><a href="#">Employee Report</a></li>
                                        <li><a href="#">Payslip Report</a></li>

                                        <li><a href="#">Attendance Report</a></li>
                                        <li><a href="#">Leave Report</a></li>
                                        <li><a href="#">Daily Report</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-settings"></i><span>Settings</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">Website Settings <span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                              <li><a href="#" class="">Bussiness Settings</a></li>
                                                <li><a href="#">Security</a></li>
                                                 <a href="" class="">
                                                    <i class="ti ti-bell"></i></i><span>Notifications</span>
                                                </a>
                                                <li><a href="#">Connected Apps</a></li>
                                            </ul>
                                        </li>
                                       
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">App Settings<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="#">Salary Settings</a></li>
                                                <li><a href="#">Approval Settings</a></li>
                                                <li><a href="#">Invoice Settings</a></li>
                                                <li><a href="#">Leave Type</a></li>
                                                <li><a href="#">Custom Fields</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">System Settings<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="#">Email Settings</a></li>
                                                <li><a href="#">Email Templates</a></li>
                                                <li><a href="#">SMS Settings</a></li>
                                                <li><a href="#">SMS Templates</a></li>
                                                <li><a href="#">OTP</a></li>
                                                <li><a href="#">GDPR Cookies</a></li>
                                                <li><a href="#">Maintenance Mode</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">Financial Settings<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="#">Payment Gateways</a></li>
                                                <li><a href="#">Tax Rate</a></li>
                                                <li><a href="#">Currencies</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                      
                       
                       
                        
                       
                       
                       
                    </ul>
                </div>
            </div>
        </div>
        <!-- /Sidebar -->
  <!-- Two Col Sidebar -->
        <div class="two-col-sidebar" id="two-col-sidebar">
            <div class="sidebar sidebar-twocol">
                <div class="twocol-mini">
                    <a href="#" class="logo-small">
						<img src="<?php echo e(asset('assets/img/logo.svg')); ?>" alt="Logo">
					</a>
                    <div class="sidebar-left slimscroll">
                        <div class="nav flex-column align-items-center nav-pills" id="sidebar-tabs" role="tablist" aria-orientation="vertical">
                            <a href="#" class="nav-link active" title="Dashboard" data-bs-toggle="tab" data-bs-target="#dashboard">
								<i class="ti ti-smart-home"></i>
							</a>
                            <a href="#" class="nav-link" title="Apps" data-bs-toggle="tab" data-bs-target="#application">
								<i class="ti ti-layout-grid-add"></i>
							</a>
                        
                            <a href="" class="nav-link" title="Projects" data-bs-toggle="tab" data-bs-target="#projects">
								<i class="ti ti-users-group"></i>
							</a>
                        
                          
                            <a href="#" class="nav-link" title="Hrm" data-bs-toggle="tab" data-bs-target="#hrm">
								<i class="ti ti-user"></i>
							</a>
                            
                            <a href="#" class="nav-link" title="Finance" data-bs-toggle="tab" data-bs-target="#finance">
								<i class="ti ti-shopping-cart-dollar"></i>
							</a>
                          
                            <a href="#" class="nav-link" title="Administration" data-bs-toggle="tab" data-bs-target="#administration">
								<i class="ti ti-cash"></i>
							</a>
                           
                           
                          
                         
                            
                           
                        </div>
                    </div>
                </div>
                <div class="sidebar-right">
                    <div class="sidebar-logo mb-4">
                        <a href="#" class="logo logo-normal">
							<img src="<?php echo e(asset('assets/img/logo.svg')); ?>" alt="Logo">
						</a>
                        <a href="#" class="dark-logo">
							<img src=" <?php echo e(asset('assets/img/logo-white.svg')); ?>" alt="Logo">
						</a>
                    </div>
                    <div class="sidebar-scroll">
                        <h6 class="mb-3">Welcome to SmartHR</h6>
                        <div class="text-center rounded bg-light p-3 mb-4">
                            <div class="avatar avatar-lg online mb-3">
                                <img src="<?php echo e(asset('assets/img/profiles/avatar-02.jpg')); ?>" alt="Img" class="img-fluid rounded-circle">
                            </div>
                            <h6 class="fs-12 fw-normal mb-1"><?php echo e(Auth::user()->name); ?></h6>
                            <p class="fs-10"></p>
                        </div>
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="dashboard">
                                <ul>
                                    <li class="menu-title"><span>MAIN MENU</span></li>
                                    
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('superAdmin')): ?>
                                        <li><a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Admin Dashboard</a></li>
                                         <?php endif; ?>

                                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('employee')): ?>
                                        <li><a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Employee Dashboard</a></li>
                                      <?php endif; ?>

                                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('HR')): ?>
                                        <li><a href="" class ="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">HR Dashboard</a></li>
                                     <?php endif; ?>
                                     <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Client')): ?>
                                        <li><a href="" class="">Client Dashboard</a></li>
                                       <?php endif; ?> 
                                
                                   
                                    
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="application">
                                <ul>
                                    <li class="menu-title"><span>APPLICATION</span></li>
                                  <li><a href="#" class ="">Chat</a></li>
                                    <li><a href="#">Voice Call</a></li>
                                    <li><a href="#">Video Call</a></li>
                                    <li><a href="#">Outgoing Call</a></li>
                                    <li><a href="#">Incoming Call</a></li>
                                    <li><a href="#">Call History</a></li>
                                    <li><a href="#">Calendar</a></li>
                                    <li><a href="#">Email</a></li>
                                    <li><a href="#">To Do</a></li>
                                    <li><a href="#">Notes</a></li>
                                    <li><a href="#">File Manager</a></li>
                                    <li><a href="#">Kanban</a></li>
                                    <li><a href="#">Invoices</a></li>
                                </ul>
                            </div>
                            
                            
                            <div class="tab-pane fade" id="projects">
                                <ul>
                                    <li class="menu-title"><span>PROJECTS</span></li>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['client_read','client_create','client_write','client_delete','client_all'])): ?>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
										<i class="ti ti-users"></i><span>Clients</span>
										<span class="menu-arrow"></span>
									</a>
                                    <ul>
                                        <li><a href="<?php echo e(route('clients.index')); ?>" class ="<?php echo e(request()->routeIs('clients.index') ? 'active' : ''); ?>">Client Lists</a></li>
                                    </ul>
                                </li>
                                <?php endif; ?>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Projects</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#" class="">Project List</a></li>
                                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['task_create','task_write','task_read','task_delete','task_all'])): ?>

                                        <li><a href="<?php echo e(route('tasks.index')); ?>" class ="<?php echo e(request()->routeIs('tasks.index') ? 'active' : ''); ?>"> Task Lists</a></li>
                                       
                                    <?php endif; ?>
                                            <li><a href="#">Task Board</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                           
                            <div class="tab-pane fade" id="hrm">
                                <ul>
                                    <li class="menu-title"><span>HRM</span></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Employees</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            
                                           
                                           <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['employee_create','employee_read','employee_write','employee_delete','employee_all'])): ?>
                                        <li><a href="<?php echo e(route('employees.index')); ?>"class="<?php echo e(request()->routeIs('employees.index') ? 'active' : ''); ?>">Employee Lists</a></li>
                                          <?php endif; ?>
                                       
                                            <li><a href="#">Employee Details</a></li>
                                            
                                        
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['department_create','department_read','department_write','department_delete','department_all'])): ?>
                                        <li><a href="<?php echo e(route('departments.index')); ?>"class="<?php echo e(request()->routeIs('departments.index') ? 'active' : ''); ?>">Departments</a></li>
                                        <?php endif; ?>
                                          
                                         <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['designation_create','designation_read','designation_write','designation_delete','designation_all'])): ?>
                                          <li><a href="<?php echo e(route('designations.index')); ?>"class="<?php echo e(request()->routeIs('designations.index') ? 'active' : ''); ?>">Designations</a></li>
                                         <?php endif; ?>
                                            
                                            <li><a href="#">Policies</a></li>
                                    </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Tickets</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Tickets</a></li>
                                            <li><a href="#">Ticket Details</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['holiday_create','holiday_read','holiday_write','holiday_delete','holiday_all'])): ?>
                                    <a href="#">
										<i class="#"></i><span>Holidays</span>
									</a>
                                  <?php endif; ?>
                                  
                                  </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Attendance</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li class="submenu submenu-two">
                                                <a href="javascript:void(0);">Leaves<span
														class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="#">Leaves (Admin)</a></li>
                                                    <li><a href="#">Leave (Employee)</a></li>
                                                    <li><a href="#">Leave Settings</a></li>
                                                </ul>
                                            </li>
                                            
                                                                                 
                                        <li><a href="<?php echo e(route('attendances.index')); ?>" class="<?php echo e(request()->routeIs('attendances.index') ? 'active' : ''); ?>">Attendance </a></li>
                                     
                                       
                                        <li><a href="<?php echo e(route('attendances.admin.index')); ?>" class="<?php echo e(request()->routeIs('attendances.admin.index') ? 'active' : ''); ?>">Attendance (admin)</a></li>
                                    
                                           
                                            <li><a href="#">Timesheets</a></li>
                                            <li><a href="#">Shift & Schedule</a></li>
                                            <li><a href="#">Overtime</a></li>
                                        </ul>
                                    </li>
                                    
                                  
                                    <li><a href="#"><span>Promotion</span></a></li>
                                    <li><a href="#"><span>Resignation</span></a></li>
                                    <li><a href="#"><span>Termination</span></a></li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="finance">
                                <ul>
                                    <li class="menu-title"><span>FINANCE & ACCOUNTS</span></li>
                                 
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Sales</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Estimates</a></li>
                                            <li><a href="#">Invoices</a></li>
                                            <li><a href="#">Payments</a></li>
                                            <li> <a href="" class="">Expenses</a></li>
                                            <li><a href="#">Provident Fund</a></li>
                                            <li><a href="#">Taxes</a></li>
                                        </ul>
                                    </li>
                                  
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Accounting</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Categories</a></li>
                                            <li><a href="#">Budgets</a></li>
                                            <li><a href="#">Budget Expenses</a></li>
                                            <li><a href="#">Budget Revenues</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Payroll</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Employee Salary</a></li>
                                            <li><a href="#">Payslip</a></li>
                                            <li><a href="#">Payroll Items</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="administration">
                                <ul>
                                    <li class="menu-title"><span>ADMINISTRATION</span></li>
                                   
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Assets</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                          
                                        <li><a href="" class="">Assets</a></li>
                                     
                                            <li><a href="" class="">Asset Users</a></li>
                                           
                                        </ul>
                                    </li>
                                    
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Help & Supports</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Knowledge Base</a></li>
                                            <li><a href="#">Activities</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>User Management</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Users</a></li>
                                            <li><a href="#">Roles & Permissions</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Reports</span>
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Expense Report</a></li>
                                            <li><a href="#">Invoice Report</a></li>
                                            <li><a href="#">Payment Report</a></li>
                                            <li><a href="#">Project Report</a></li>
                                            <li><a href="#">Task Report</a></li>
                                            <li><a href="#">User Report</a></li>
                                            <li><a href="#">Employee Report</a></li>
                                            <li><a href="#">Payslip Report</a></li>
                                            <li><a href="#">Attendance Report</a></li>
                                            <li><a href="#">Leave Report</a></li>
                                            <li><a href="#">Daily Report</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
											General Settings
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Profile</a></li>
                                            <li><a href="#">Security</a></li>
                                          <a href="" class="">
										<i class="ti ti-bell"></i></i><span>Notifications</span>
									</a>
                                            <li><a href="#">Connected Apps</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
											Website Settings
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                             <li><a href="" class="">Bussiness Settings</a></li>
                                            <li><a href="#">SEO Settings</a></li>
                                            <li><a href="#">Localization</a></li>
                                            <li><a href="#">Prefixes</a></li>
                                            <li><a href="#">Preferences</a></li>
                                            <li><a href="#">Appearance</a></li>
                                            <li><a href="#">Language</a></li>
                                            <li><a href="#">Authentication</a></li>
                                            <li><a href="#">AI Settings</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">App Settings<span class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="#">Salary Settings</a></li>
                                            <li><a href="#">Approval Settings</a></li>
                                            <li><a href="#">Invoice Settings</a></li>
                                            <li><a href="#">Leave Type</a></li>
                                            <li><a href="#">Custom Fields</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
											System Settings
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Email Settings</a></li>
                                            <li><a href="#">Email Templates</a></li>
                                            <li><a href="#">SMS Settings</a></li>
                                            <li><a href="#">SMS Templates</a></li>
                                            <li><a href="#">OTP</a></li>
                                            <li><a href="#">GDPR Cookies</a></li>
                                            <li><a href="#">Maintenance Mode</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
											Financial Settings
											<span class="menu-arrow"></span>
										</a>
                                        <ul>
                                            <li><a href="#">Payment Gateways</a></li>
                                            <li><a href="#">Tax Rate</a></li>
                                            <li><a href="#">Currencies</a></li>
                                        </ul>
                                    </li>
                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Two Col Sidebar -->

        <!-- Stacked Sidebar -->
        <div class="stacked-sidebar" id="stacked-sidebar">
            <div class="sidebar sidebar-stacked" style="display: flex !important;">
                <div class="stacked-mini">
                    <a href="#" class="logo-small">
						<img src="<?php echo e(asset('assets/img/logo.svg')); ?>" alt="Logo">
					</a>
                    <div class="sidebar-left slimscroll">
                        <div class="d-flex align-items-center flex-column">
                            <div class="mb-1 notification-item">
                                <a href="#" class="btn btn-menubar position-relative">
									<i class="ti ti-bell"></i>
									<span class="notification-status-dot"></span>
								</a>
                            </div>
                            <div class="mb-1">
                                <a href="#" class="btn btn-menubar btnFullscreen">
									<i class="ti ti-maximize"></i>
								</a>
                            </div>
                            <div class="mb-1">
                                <a href="#" class="btn btn-menubar">
									<i class="ti ti-layout-grid-remove"></i>
								</a>
                            </div>
                            <div class="mb-1">
                                <a href="#" class="btn btn-menubar position-relative">
									<i class="ti ti-brand-hipchat"></i>
									<span class="badge bg-info rounded-pill d-flex align-items-center justify-content-center header-badge">5</span>
								</a>
                            </div>
                            <div class="mb-1">
                                <a href="#" class="btn btn-menubar">
									<i class="ti ti-mail"></i>
								</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sidebar-right d-flex justify-content-between flex-column">
                    <div class="sidebar-scroll">
                        <h6 class="mb-3">Welcome to SmartHR</h6>
                        <div class="sidebar-profile text-center rounded bg-light p-3 mb-4">
                            <div class="avatar avatar-lg online mb-3">
                                <?php
                                            $employee = Auth::user();
                                    ?>
                                <img src="<?php echo e(asset('assets/img/profiles/avatar-02.jpg')); ?>" alt="Img" class="img-fluid rounded-circle">
                            </div>
                            <h6 class="fs-12 fw-normal mb-1"><?php echo e(Auth::user()->name); ?></h6>
                            <p class="fs-10"></p>
                        </div>
                        <div class="stack-menu">
                            <div class="nav flex-column align-items-center nav-pills" role="tablist" aria-orientation="vertical">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <a href="#menu-dashboard" role="tab" class="nav-link active" title="Dashboard" data-bs-toggle="tab" data-bs-target="#menu-dashboard" aria-selected="true">
											<span><i class="ti ti-smart-home"></i></span>
											<p>Dashboard</p>
										</a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#menu-application" role="tab" class="nav-link" title="Apps" data-bs-toggle="tab" data-bs-target="#menu-application" aria-selected="false">
											<span><i class="ti ti-layout-grid-add"></i></span>
											<p>Applications</p>
										</a>
                                    </div>
                                  
                                   
                                    <div class="col-6">
                                        <a href="#menu-project" role="tab" class="nav-link" title="Projects" data-bs-toggle="tab" data-bs-target="#menu-project" aria-selected="false">
											<span><i class="ti ti-folder"></i></span>
											<p>Projects</p>
										</a>
                                    </div>
                                
                                    <div class="col-6">
                                        <a href="#menu-hrm" role="tab" class="nav-link" title="HRM" data-bs-toggle="tab" data-bs-target="#menu-hrm" aria-selected="false">
											<span><i class="ti ti-users"></i></span>
											<p>Hrm</p>
										</a>
                                    </div>
                                    
                                    <div class="col-6">
                                        <a href="#menu-finance" role="tab" class="nav-link" title="Finance & Accounts" data-bs-toggle="tab" data-bs-target="#menu-finance" aria-selected="false">
											<span><i class="ti ti-shopping-cart-dollar"></i></span>
											<p>Finance & Accounts</p>
										</a>
                                    </div>
                                  
                                    <div class="col-6">
                                        <a href="#menu-administration" role="tab" class="nav-link" title="Administration" data-bs-toggle="tab" data-bs-target="#menu-administration" aria-selected="false">
											<span><i class="ti ti-cash"></i></span>
											<p>Administration</p>
										</a>
                                    </div>
                                 
                                    
                                  
                                    
                                </div>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="menu-dashboard">
                                    <ul class="stack-submenu">
                                      
                                        <li><a href="#" class="#">Admin Dashboard</a></li>
                                        
                                        <li><a href="#" class="#">Employee Dashboard</a></li>
                                      
                                        <li><a href="#" class="#">HR Dashboard</a></li>
                                      
                                        <li><a href="#" class="#">Client Dashboard</a></li>
                                      
                                        
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="menu-application">
                                    <ul class="stack-submenu">
                                       
                                       <li><a href="" class ="">Chat</a></li>
                                        <li class="submenu submenu-two">
                                            <a href="#">Calls<span
													class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="#">Voice Call</a></li>
                                                <li><a href="#">Video Call</a></li>
                                                <li><a href="#">Outgoing Call</a></li>
                                                <li><a href="#">Incoming Call</a></li>
                                                <li><a href="#">Call History</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Calendar</a></li>
                                        <li><a href="#">Email</a></li>
                                        <li><a href="#">To Do</a></li>
                                        <li><a href="#">Notes</a></li>
                                        
                                        <li><a href="#">File Manager</a></li>
                                        <li><a href="#">Kanban</a></li>
                                        <li><a href="#">Invoices</a></li>
                                      
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="menu-project">
                                    <ul class="stack-submenu">
                                     <li><a href="#" class ="#">Client Lists</a></li>
                                        <li class="submenu">
                                     
                                                <a href="javascript:void(0);"><span>Projects</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <ul>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['project_read','project_write','project_create','project_delete','project_all'])): ?>
                                                    <li><a href="<?php echo e(route('projects.index')); ?>" class ="<?php echo e(request()->routeIs('projects.index') ? 'active' : ''); ?>">Project </a></li>
                                                <?php endif; ?>
                                     
                                               <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['task_create','task_write','task_read','task_delete','task_all'])): ?>
                                                <li><a href="<?php echo e(route('tasks.index')); ?>" class ="<?php echo e(request()->routeIs('tasks.index') ? 'active' : ''); ?>"> Task Lists</a></li>
                                            <?php endif; ?>
                                                <li><a href="#">Task Board</a></li>
                                        
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                
                                <div class="tab-pane fade" id="menu-hrm">
                                    <ul class="stack-submenu">
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Employees</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                               
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['employee_create','employee_read','employee_write','employee_delete','employee_all'])): ?>
                                                <li><a href="<?php echo e(route('employees.index')); ?>"class="<?php echo e(request()->routeIs('employees.index') ? 'active' : ''); ?>">Employee Lists</a></li>
                                                <?php endif; ?>
                                       
                                                <li><a href="#">Employee Details</a></li>
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['department_create','department_read','department_write','department_delete','department_all'])): ?>
                                                <li><a href="<?php echo e(route('departments.index')); ?>"class="<?php echo e(request()->routeIs('departments.index') ? 'active' : ''); ?>">Departments</a></li>
                                                <?php endif; ?>
                                                
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['designation_create','designation_read','designation_write','designation_delete','designation_all'])): ?>
                                                <li><a href="<?php echo e(route('designations.index')); ?>"class="<?php echo e(request()->routeIs('designations.index') ? 'active' : ''); ?>">Designations</a></li>
                                                <?php endif; ?>
                                            
                                                <li><a href="#">Policies</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Tickets</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Tickets</a></li>
                                                <li><a href="#">Ticket Details</a></li>
                                            </ul>
                                        </li>
                                        <li> 
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['holiday_create','holiday_read','holiday_write','holiday_delete','holiday_all'])): ?>
                                    <a href="#">
										<i class="#"></i><span>Holidays</span>
									</a>
                                  <?php endif; ?>
                                
                                  </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Attendance</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li class="submenu submenu-two">
                                               
                                                    <ul>
                                                        <li><a href="#">Leaves (Admin)</a></li>
                                                        <li><a href="" class="">Leave (Employee)</a></li>
                                                        <li><a href="#">Leave Settings</a></li>
                                                    </ul>
                                                </li>
                                              
                                          
                                             
                                                                                      
                                        <li><a href="<?php echo e(route('attendances.index')); ?>" class="<?php echo e(request()->routeIs('attendances.index') ? 'active' : ''); ?>">Attendance </a></li>
                                     
                                   
                                        <li><a href="<?php echo e(route('attendances.admin.index')); ?>" class="<?php echo e(request()->routeIs('attendances.admin.index') ? 'active' : ''); ?>">Attendance (admin)</a></li>
                                    
                                              
                                                <li><a href="#">Timesheets</a></li>
                                                <li><a href="#">Shift & Schedule</a></li>
                                                <li><a href="#">Overtime</a></li>
                                            </ul>
                                        </li>
                                        
                                      
                                        <li><a href="#"><span>Promotion</span></a></li>
                                        <li><a href="#"><span>Resignation</span></a></li>
                                        <li><a href="#"><span>Termination</span></a></li>
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="menu-finance">
                                    <ul class="stack-submenu">
                                    
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Sales</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Estimates</a></li>
                                                <li><a href="#">Invoices</a></li>
                                                <li><a href="#">Payments</a></li>
                                                <li> <a href="" class="">Expenses</a></li>
                                                <li><a href="#">Provident Fund</a></li>
                                                <li><a href="#">Taxes</a></li>
                                            </ul>
                                        </li>
                                     
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Accounting</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Categories</a></li>
                                                <li><a href="#">Budgets</a></li>
                                                <li><a href="#">Budget Expenses</a></li>
                                                <li><a href="#">Budget Revenues</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Payroll</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Employee Salary</a></li>
                                                <li><a href="#">Payslip</a></li>
                                                <li><a href="#">Payroll Items</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="menu-administration">
                                    <ul class="stack-submenu">
                                        <li class="submenu">
                                          
                                            <a href="javascript:void(0);"><span>Assets</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                             
                                        <li><a href="" class="">Assets</a></li>
                                    
                                                <li><a href="" class="">Asset Users</a></li>
                                            </ul>
                                        </li>
                                       
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Help & Supports</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Knowledge Base</a></li>
                                                <li><a href="#">Activities</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>User Management</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Users</a></li>
                                                <li><a href="#">Roles & Permissions</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Reports</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Expense Report</a></li>
                                                <li><a href="#">Invoice Report</a></li>
                                                <li><a href="#">Payment Report</a></li>
                                                <li><a href="#">Project Report</a></li>
                                                <li><a href="#">Task Report</a></li>
                                                <li><a href="#">User Report</a></li>
                                                <li><a href="#">Employee Report</a></li>
                                                <li><a href="#">Payslip Report</a></li>
                                                <li><a href="#">Attendance Report</a></li>
                                                <li><a href="#">Leave Report</a></li>
                                                <li><a href="#">Daily Report</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);">
												General Settings
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Profile</a></li>
                                                <li><a href="#">Security</a></li>
                                          <a href="" class="">
                                                <i class="ti ti-bell"></i></i><span>Notifications</span>
                                            </a>
                                                <li><a href="#">Connected Apps</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);">
												Website Settings
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                               <li><a href="" class="">Bussiness Settings</a></li>
                                                <li><a href="#">SEO Settings</a></li>
                                                <li><a href="#">Localization</a></li>
                                                <li><a href="#">Prefixes</a></li>
                                                <li><a href="#">Preferences</a></li>
                                                <li><a href="#">Appearance</a></li>
                                                <li><a href="#">Language</a></li>
                                                <li><a href="#">Authentication</a></li>
                                                <li><a href="#">AI Settings</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);">App Settings<span class="menu-arrow"></span></a>
                                            <ul>
                                                <li><a href="#">Salary Settings</a></li>
                                                <li><a href="#">Approval Settings</a></li>
                                                <li><a href="#">Invoice Settings</a></li>
                                                <li><a href="#">Leave Type</a></li>
                                                <li><a href="#">Custom Fields</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);">
												System Settings
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Email Settings</a></li>
                                                <li><a href="#">Email Templates</a></li>
                                                <li><a href="#">SMS Settings</a></li>
                                                <li><a href="#">SMS Templates</a></li>
                                                <li><a href="#">OTP</a></li>
                                                <li><a href="#">GDPR Cookies</a></li>
                                                <li><a href="#">Maintenance Mode</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);">
												Financial Settings
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="#">Payment Gateways</a></li>
                                                <li><a href="#">Tax Rate</a></li>
                                                <li><a href="#">Currencies</a></li>
                                            </ul>
                                        </li>
                                       
                                    </ul>
                                </div>
                               
                            
                           
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <!-- /Stacked Sidebar --><?php /**PATH C:\Users\ajil2\Downloads\hrms_laravel\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>