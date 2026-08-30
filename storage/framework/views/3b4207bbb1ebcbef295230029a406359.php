 <!-- Header -->
        <div class="header">
            <div class="main-header">

                <div class="header-left">
                    <a href="index" class="logo">
						<img src="<?php echo e(asset('assets/img/logo.svg')); ?>" alt="Logo">
					</a>
                    <a href="index" class="dark-logo">
						<img src="<?php echo e(asset('assets/img/logo-white.svg')); ?>" alt="Logo">
					</a>
                </div>

                <a id="mobile_btn" class="mobile_btn" href="#sidebar">
					<span class="bar-icon">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</a>

                <div class="header-user">
                    <div class="nav user-menu nav-list">

                        <div class="me-auto d-flex align-items-center" id="header-search">
                            <a id="toggle_btn" href="javascript:void(0);" class="btn btn-menubar me-2">
								<i class="ti ti-arrow-bar-to-left"></i>
							</a>
                            <!-- Search -->
                            <div class="input-group input-group-flat d-inline-flex me-2">
                                <input type="text" class="form-control" placeholder="Search in HRMS">
                                <span class="input-group-text">
									<kbd>CTRL + / </kbd>
								</span>
                            </div>
                            <!-- /Search -->
                            <div class="dropdown crm-dropdown">
                                <a href="#" class="btn btn-menubar me-2" data-bs-toggle="dropdown">
									<i class="ti ti-layout-grid"></i>
								</a>
                                <div class="dropdown-menu dropdown-lg dropdown-menu-start">
                                    <div class="card mb-0 border-0 shadow-none">
                                        <div class="card-header">
                                            <h4>CRM</h4>
                                        </div>
                                        <div class="card-body pb-1">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <a href="contacts" class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-user-shield text-default me-2"></i>Contacts
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
                                                    <a href="deals-grid" class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-heart-handshake text-default me-2"></i>Deals
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
                                                    <a href="pipeline" class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i
																class="ti ti-timeline-event-text text-default me-2"></i>Pipeline
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
                                                </div>
                                                <div class="col-sm-6">
                                                    <a href="companies-grid" class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-building text-default me-2"></i>Companies
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
                                                    <a href="leads-grid" class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-user-check text-default me-2"></i>Leads
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
                                                    <a href="activity" class="d-flex align-items-center justify-content-between p-2 crm-link mb-3">
														<span class="d-flex align-items-center me-3">
															<i class="ti ti-activity text-default me-2"></i>Activities
														</span>
														<i class="ti ti-arrow-right"></i>
													</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="profile-settings" class="btn btn-menubar">
								<i class="ti ti-settings-cog"></i>
							</a>
                        </div>

                        <!-- Horizontal Single -->
                        <div class="sidebar sidebar-horizontal" id="horizontal-single">
                            <div class="sidebar-menu">
                                <div class="main-menu">
                                    <ul class="nav-menu">
                                        <li class="menu-title">
                                            <span>Main</span>
                                        </li>
                                        <li class="submenu">
                                            <a href="#" class="active subdrop">
												<i class="ti ti-smart-home"></i><span>Dashboard</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="index">Admin Dashboard</a></li>
                                                <li><a href="employee-dashboard">Employee Dashboard</a></li>
                                                <li><a href="deals-dashboard">Deals Dashboard</a></li>
                                                <li><a href="leads-dashboard">Leads Dashboard</a></li>
                                                <li><a href="hr-dashboard" class="active">HR Dashboard</a></li>
                                                <li><a href="payroll-dashboard">Payroll Dashboard</a></li>
                                                <li><a href="recruitment-dashboard">Recruitment Dashboard</a></li>
                                                <li><a href="attendance-dashboard">Attendance Dashboard</a></li>
                                                <li><a href="finance-dashboard">Finance Dashboard</a></li>
                                                <li><a href="it-admin-dashboard">IT Admin Dashboard</a></li>
                                                <li><a href="asset-dashboard">Asset Dashboard</a></li>
                                                <li><a href="help-desk-dashboard">Help Desk Dashboard</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="#">
												<i class="ti ti-user-star"></i><span>Super Admin</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="dashboard">Dashboard</a></li>
                                                <li><a href="companies">Companies</a></li>
                                                <li><a href="subscription">Subscriptions</a></li>
                                                <li><a href="packages">Packages</a></li>
                                                <li><a href="domain">Domain</a></li>
                                                <li><a href="purchase-transaction">Purchase Transaction</a></li>
                                                <li><a href="agents">Agents</a></li>
                                                <li><a href="tenant-usage-metrics">Tenant Usage Metrics</a></li>
                                                <li><a href="tenant-support-tickets">Tenant Support Tickets</a>
                                                </li>
                                                <li class="submenu submenu-two">
                                                    <a href="tickets">Tickets<span
															class="menu-arrow inside-submenu"></span></a>
                                                    <ul>
                                                        <li><a href="agents">Agents</a></li>
                                                        <li><a href="sla-policies">SLA Policies</a></li>
                                                        <li><a href="escalation-rules">Escalation Rules</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="#">
												<i class="ti ti-layout-grid-add"></i><span>Applications</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="chat">Chat</a></li>
                                                <li class="submenu submenu-two">
                                                    <a href="javascript:void(0);">Calls<span
															class="menu-arrow inside-submenu"></span></a>
                                                    <ul>
                                                        <li><a href="voice-call">Voice Call</a></li>
                                                        <li><a href="video-call">Video Call</a></li>
                                                        <li><a href="outgoing-call">Outgoing Call</a></li>
                                                        <li><a href="incoming-call">Incoming Call</a></li>
                                                        <li><a href="call-history">Call History</a></li>
                                                    </ul>
                                                </li>
                                                <li><a href="calendar">Calendar</a></li>
                                                <li><a href="email">Email</a></li>
                                                <li><a href="todo">To Do</a></li>
                                                <li><a href="notes">Notes</a></li>
                                                <li><a href="file-manager">File Manager</a></li>
                                                <li><a href="kanban-view">Kanban</a></li>
                                                <li><a href="invoices">Invoices</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);"><i
													class="ti ti-layout-board-split"></i>Layout<span
													class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li>
                                                    <a href="layout-horizontal">
														<i class="ti ti-layout-navbar"></i><span>Horizontal</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-detached">
														<i class="ti ti-details"></i><span>Detached</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-modern">
														<i class="ti ti-layout-board-split"></i><span>Modern</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-two-column">
														<i class="ti ti-columns-2"></i><span>Two Column </span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-hovered">
														<i class="ti ti-column-insert-left"></i><span>Hovered</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-box">
														<i class="ti ti-layout-align-middle"></i><span>Boxed</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-horizontal-single">
														<i class="ti ti-layout-navbar-inactive"></i><span>Horizontal
															Single</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-horizontal-overlay">
														<i class="ti ti-layout-collage"></i><span>Horizontal
															Overlay</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-horizontal-box">
														<i class="ti ti-layout-board"></i><span>Horizontal Box</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-horizontal-sidemenu">
														<i class="ti ti-table"></i><span>Menu Aside</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-vertical-transparent">
														<i class="ti ti-layout"></i><span>Transparent</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-without-header">
														<i class="ti ti-layout-sidebar"></i><span>Without Header</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-rtl">
														<i class="ti ti-text-direction-rtl"></i><span>RTL</span>
													</a>
                                                </li>
                                                <li>
                                                    <a href="layout-dark">
														<i class="ti ti-moon"></i><span>Dark</span>
													</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="#">
												<i class="ti ti-user-star"></i><span>Projects</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li>
                                                    <a href="clients-grid"><span>Clients</span>
													</a>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Projects</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="projects-grid">Projects</a></li>
                                                        <li><a href="tasks">Tasks</a></li>
                                                        <li><a href="task-board">Task Board</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);">Crm<span
															class="menu-arrow"></span></a>
                                                    <ul>
                                                        <li><a href="contacts-grid"><span>Contacts</span></a></li>
                                                        <li><a href="companies-grid"><span>Companies</span></a>
                                                        </li>
                                                        <li><a href="deals-grid"><span>Deals</span></a></li>
                                                        <li><a href="leads-grid"><span>Leads</span></a></li>
                                                        <li><a href="pipeline"><span>Pipeline</span></a></li>
                                                        <li><a href="analytics"><span>Analytics</span></a></li>
                                                        <li><a href="activity"><span>Activities</span></a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);">hrm<span
															class="menu-arrow"></span></a>
                                                    <ul>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);"><span>Employees</span>
																<span class="menu-arrow"></span>
															</a>
                                                            <ul>
                                                                <li><a href="employees">Employee Lists</a></li>
                                                                <li><a href="employees-grid">Employee Grid</a></li>
                                                                <li><a href="employee-details">Employee Details</a>
                                                                </li>
                                                                <li><a href="departments">Departments</a></li>
                                                                <li><a href="designations">Designations</a></li>
                                                                <li><a href="policy">Policies</a></li>
                                                            </ul>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Tickets</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="tickets">Tickets</a></li>
                                                        <li><a href="ticket-details">Ticket Details</a></li>
                                                        <li><a href="ticket-automation">Ticket Automation</a></li>
                                                        <li><a href="ticket-reports">Ticket Reports</a></li>
                                                    </ul>
                                                </li>
                                                <li><a href="holidays"><span>Holidays</span></a></li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Attendance</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Leaves<span
																	class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="leaves">Leaves (Admin)</a></li>
                                                                <li><a href="leaves-employee">Leave (Employee)</a>
                                                                </li>
                                                                <li><a href="leave-settings">Leave Settings</a>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li><a href="attendance-admin">Attendance (Admin)</a></li>
                                                        <li><a href="attendance-employee">Attendance (Employee)</a>
                                                        </li>
                                                        <li><a href="timesheets">Timesheets</a></li>
                                                        <li><a href="schedule-timing">Shift & Schedule</a></li>
                                                        <li><a href="shift-swap-requests">Shift Swap Requests</a>
                                                        </li>
                                                        <li><a href="overtime">Overtime</a></li>
                                                        <li><a href="holiday-calendar">Holiday Calendar</a></li>
                                                        <li><a href="work-from-home">WFH Management</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Performance</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="performance-indicator">Performance
																Indicator</a></li>
                                                        <li><a href="performance-review">Performance Review</a>
                                                        </li>
                                                        <li><a href="performance-appraisal">Performance
																Appraisal</a></li>
                                                        <li><a href="goal-tracking">Goal List</a></li>
                                                        <li><a href="goal-type">Goal Type</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Training</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="training">Training List</a></li>
                                                        <li><a href="trainers">Trainers</a></li>
                                                        <li><a href="training-type">Training Type</a></li>
                                                        <li><a href="certification-track">Certification
																Tracking</a></li>
                                                        <li><a href="learning-analytics">Learning Analytics</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li><a href="probation-management"><span>Probation
															Management</span></a></li>
                                                <li><a href="notice-period-tracker"><span>Notice Period
															Tracker</span></a></li>
                                                <li><a href="promotion"><span>Promotion</span></a></li>
                                                <li><a href="resignation"><span>Resignation</span></a></li>
                                                <li><a href="termination"><span>Termination</span></a></li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Recruitment</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="job-list">Jobs</a></li>
                                                        <li><a href="candidates">Candidates</a></li>
                                                        <li><a href="refferals">Referrals</a></li>
                                                        <li><a href="resume-parsing">Resume Parsing</a></li>
                                                        <li><a href="campus-hiring">Campus Hiring</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="#">
												<i class="ti ti-user-star"></i><span>Administration</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Sales</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="estimates">Estimates</a></li>
                                                        <li><a href="invoices">Invoices</a></li>
                                                        <li><a href="payments">Payments</a></li>
                                                        <li><a href="expenses">Expenses</a></li>
                                                        <li><a href="provident-fund">Provident Fund</a></li>
                                                        <li><a href="taxes">Taxes</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Accounting</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="categories">Categories</a></li>
                                                        <li><a href="budgets">Budgets</a></li>
                                                        <li><a href="budget-expenses">Budget Expenses</a></li>
                                                        <li><a href="budget-revenues">Budget Revenues</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Payroll</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="employee-salary">Employee Salary</a></li>
                                                        <li><a href="payslip">Payslip</a></li>
                                                        <li><a href="payroll">Payroll Items</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Assets</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="assets">Assets</a></li>
                                                        <li><a href="asset-categories">Asset Categories</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Help & Supports</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="knowledgebase">Knowledge Base</a></li>
                                                        <li><a href="activity">Activities</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>User Management</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="users">Users</a></li>
                                                        <li><a href="roles-permissions">Roles & Permissions</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Reports</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li><a href="expenses-report">Expense Report</a></li>
                                                        <li><a href="invoice-report">Invoice Report</a></li>
                                                        <li><a href="payment-report">Payment Report</a></li>
                                                        <li><a href="project-report">Project Report</a></li>
                                                        <li><a href="task-report">Task Report</a></li>
                                                        <li><a href="user-report">User Report</a></li>
                                                        <li><a href="employee-report">Employee Report</a></li>
                                                        <li><a href="payslip-report">Payslip Report</a></li>
                                                        <li><a href="attendance-report">Attendance Report</a></li>
                                                        <li><a href="leave-report">Leave Report</a></li>
                                                        <li><a href="daily-report">Daily Report</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Settings</span>
														<span class="menu-arrow"></span>
													</a>
                                                    <ul>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">General Settings<span
																	class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="profile-settings">Profile</a></li>
                                                                <li><a href="security-settings">Security</a></li>
                                                                <li><a href="notification-settings">Notifications</a>
                                                                </li>
                                                                <li><a href="connected-apps">Connected Apps</a>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Website Settings<span
																	class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="business-settings">Business
																		Settings</a></li>
                                                                <li><a href="seo-settings">SEO Settings</a></li>
                                                                <li><a href="localization-settings">Localization</a>
                                                                </li>
                                                                <li><a href="prefixes">Prefixes</a></li>
                                                                <li><a href="preferences">Preferences</a></li>
                                                                <li><a href="appearance">Appearance</a></li>
                                                                <li><a href="language">Language</a></li>
                                                                <li><a href="authentication-settings">Authentication</a>
                                                                </li>
                                                                <li><a href="ai-settings">AI Settings</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">App Settings<span
																	class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="salary-settings">Salary Settings</a>
                                                                </li>
                                                                <li><a href="approval-settings">Approval
																		Settings</a></li>
                                                                <li><a href="invoice-settings">Invoice Settings</a>
                                                                </li>
                                                                <li><a href="leave-type">Leave Type</a></li>
                                                                <li><a href="custom-fields">Custom Fields</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">System Settings<span
																	class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="email-settings">Email Settings</a>
                                                                </li>
                                                                <li><a href="email-template">Email Templates</a>
                                                                </li>
                                                                <li><a href="sms-settings">SMS Settings</a></li>
                                                                <li><a href="sms-template">SMS Templates</a></li>
                                                                <li><a href="otp-settings">OTP</a></li>
                                                                <li><a href="gdpr">GDPR Cookies</a></li>
                                                                <li><a href="maintenance-mode">Maintenance Mode</a>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Financial Settings<span
																	class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="payment-gateways">Payment Gateways</a>
                                                                </li>
                                                                <li><a href="tax-rates">Tax Rate</a></li>
                                                                <li><a href="currencies">Currencies</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Other Settings<span
																	class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="custom-css">Custom CSS</a></li>
                                                                <li><a href="custom-js">Custom JS</a></li>
                                                                <li><a href="cronjob">Cronjob</a></li>
                                                                <li><a href="storage-settings">Storage</a></li>
                                                                <li><a href="ban-ip-address">Ban IP Address</a>
                                                                </li>
                                                                <li><a href="backup">Backup</a></li>
                                                                <li><a href="clear-cache">Clear Cache</a></li>
                                                            </ul>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="#">
												<i class="ti ti-page-break"></i><span>Pages</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li><a href="starter">Starter</a></li>
                                                <li><a href="profile">Profile</a></li>
                                                <li><a href="profile-settings">Profile Settings</a></li>
                                                <li><a href="gallery">Gallery</a></li>
                                                <li><a href="search-result">Search Results</a></li>
                                                <li><a href="timeline">Timeline</a></li>
                                                <li><a href="pricing">Pricing</a></li>
                                                <li><a href="coming-soon">Coming Soon</a></li>
                                                <li><a href="under-maintenance">Under Maintenance</a></li>
                                                <li><a href="under-construction">Under Construction</a></li>
                                                <li><a href="api-keys">API Keys</a></li>
                                                <li><a href="privacy-policy">Privacy Policy</a></li>
                                                <li><a href="terms-condition">Terms & Conditions</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="#">
												<i class="ti ti-vector-triangle"></i><span>Extras</span>
												<span class="menu-arrow"></span>
											</a>
                                            <ul>
                                                <li class="submenu">
                                                    <a href="#"><span>Content</span> <span
															class="menu-arrow"></span></a>
                                                    <ul>
                                                        <li><a href="pages">Pages</a></li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Blogs<span
																	class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="blogs">All Blogs</a></li>
                                                                <li><a href="blog-categories">Categories</a></li>
                                                                <li><a href="blog-comments">Comments</a></li>
                                                                <li><a href="blog-tags">Tags</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Locations<span
																	class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="countries">Countries</a></li>
                                                                <li><a href="states">States</a></li>
                                                                <li><a href="cities">Cities</a></li>
                                                            </ul>
                                                            <li><a href="testimonials">Testimonials</a></li>
                                                            <li><a href="faq">FAQ’S</a></li>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="#">
												<span>Authentication</span>
												<span class="menu-arrow"></span>
											</a>
                                                    <ul>
                                                        <li class="submenu"><a href="javascript:void(0);" class="">Login<span
															class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="login">Cover</a></li>
                                                                <li><a href="login-2">Illustration</a></li>
                                                                <li><a href="login-3">Basic</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu"><a href="javascript:void(0);" class="">Register<span
															class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="register">Cover</a></li>
                                                                <li><a href="register-2">Illustration</a></li>
                                                                <li><a href="register-3">Basic</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu"><a href="javascript:void(0);">Forgot Password<span
															class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="forgot-password">Cover</a></li>
                                                                <li><a href="forgot-password-2">Illustration</a></li>
                                                                <li><a href="forgot-password-3">Basic</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu"><a href="javascript:void(0);">Reset Password<span
															class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="reset-password">Cover</a></li>
                                                                <li><a href="reset-password-2">Illustration</a></li>
                                                                <li><a href="reset-password-3">Basic</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu"><a href="javascript:void(0);">Email
														Verification<span class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="email-verification">Cover</a></li>
                                                                <li><a href="email-verification-2">Illustration</a></li>
                                                                <li><a href="email-verification-3">Basic</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu"><a href="javascript:void(0);">2 Step
														Verification<span class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="two-step-verification">Cover</a></li>
                                                                <li><a href="two-step-verification-2">Illustration</a></li>
                                                                <li><a href="two-step-verification-3">Basic</a></li>
                                                            </ul>
                                                        </li>
                                                        <li><a href="lock-screen">Lock Screen</a></li>
                                                        <li><a href="error-404">404 Error</a></li>
                                                        <li><a href="error-500">500 Error</a></li>
                                                    </ul>
                                                </li>
                                                <li class="submenu">
                                                    <a href="#">
												<span>UI Interface</span>
												<span class="menu-arrow"></span>
											</a>
                                                    <ul>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Base UI<span
															class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="ui-alerts">Alerts</a></li>
                                                                <li><a href="ui-accordion">Accordion</a></li>
                                                                <li><a href="ui-avatar">Avatar</a></li>
                                                                <li><a href="ui-badges">Badges</a></li>
                                                                <li><a href="ui-breadcrumb">Breadcrumb</a></li>
                                                                <li><a href="ui-buttons">Buttons</a></li>
                                                                <li><a href="ui-buttons-group">Button Group</a></li>
                                                                <li><a href="ui-cards">Card</a></li>
                                                                <li><a href="ui-carousel">Carousel</a></li>
                                                                <li><a href="ui-collapse">Collapse</a></li>
                                                                <li><a href="ui-dropdowns">Dropdowns</a></li>
                                                                <li><a href="ui-ratio">Ratio</a></li>
                                                                <li><a href="ui-grid">Grid</a></li>
                                                                <li><a href="ui-images">Images</a></li>
                                                                <li><a href="ui-links">Links</a></li>
                                                                <li><a href="ui-list-groups">List Groups</a></li>
                                                                <li><a href="ui-modals">Modals</a></li>
                                                                <li><a href="ui-offcanvas">Offcanvas</a></li>
                                                                <li><a href="ui-pagination">Pagination</a></li>
                                                                <li><a href="ui-placeholders">Placeholders</a></li>
                                                                <li><a href="ui-popovers">Popovers</a></li>
                                                                <li><a href="ui-progress">Progress</a></li>
                                                                <li><a href="ui-spinner">Spinner</a></li>
                                                                <li><a href="ui-nav-tabs">Tabs</a></li>
                                                                <li><a href="ui-toasts">Toasts</a></li>
                                                                <li><a href="ui-tooltips">Tooltips</a></li>
                                                                <li><a href="ui-typography">Typography</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);"> Advanced UI<span
															class="menu-arrow"></span> </a>
                                                            <ul>
                                                                <li><a href="ui-dragula">Dragula</a></li>
                                                                <li><a href="ui-clipboard">Clipboard</a></li>
                                                                <li><a href="ui-sweetalerts">Sweet Alerts</a></li>
                                                                <li><a href="ui-lightbox">Lightbox</a></li>
                                                                <li><a href="ui-scrollbar">Scrollbar</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Forms<span class="menu-arrow"></span>
													</a>
                                                            <ul>
                                                                <li class="submenu submenu-two">
                                                                    <a href="javascript:void(0);">Form Elements<span
																	class="menu-arrow inside-submenu"></span></a>
                                                                    <ul>
                                                                        <li><a href="form-basic-inputs">Basic Inputs</a>
                                                                        </li>
                                                                        <li><a href="form-checkbox-radios">Checkbox &
																		Radios</a></li>
                                                                        <li><a href="form-input-groups">Input Groups</a>
                                                                        </li>
                                                                        <li><a href="form-grid-gutters">Grid & Gutters</a>
                                                                        </li>
                                                                        <li><a href="form-select">Form Select</a></li>
                                                                        <li><a href="form-mask">Input Masks</a></li>
                                                                        <li><a href="form-fileupload">File Uploads</a></li>
                                                                    </ul>
                                                                </li>
                                                                <li class="submenu submenu-two">
                                                                    <a href="javascript:void(0);">Layouts<span
																	class="menu-arrow inside-submenu"></span></a>
                                                                    <ul>
                                                                        <li><a href="form-horizontal">Horizontal Form</a>
                                                                        </li>
                                                                        <li><a href="form-vertical">Vertical Form</a></li>
                                                                        <li><a href="form-floating-labels">Floating
																		Labels</a></li>
                                                                    </ul>
                                                                </li>
                                                                <li><a href="form-validation">Form Validation</a></li>
                                                                <li><a href="form-select2">Select2</a></li>
                                                                <li><a href="form-wizard">Form Wizard</a></li>
                                                                <li><a href="form-pickers">Form Picker</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Tables<span
															class="menu-arrow"></span></a>
                                                            <ul>
                                                                <li><a href="tables-basic">Basic Tables </a></li>
                                                                <li><a href="data-tables">Data Table </a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Charts<span class="menu-arrow"></span>
													</a>
                                                            <ul>
                                                                <li><a href="chart-apex">Apex Charts</a></li>
                                                                <li><a href="chart-c3">Chart C3</a></li>
                                                                <li><a href="chart-js">Chart Js</a></li>
                                                                <li><a href="chart-morris">Morris Charts</a></li>
                                                                <li><a href="chart-flot">Flot Charts</a></li>
                                                                <li><a href="chart-peity">Peity Charts</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class="submenu">
                                                            <a href="javascript:void(0);">Icons<span class="menu-arrow"></span>
													</a>
                                                            <ul>
                                                                <li><a href="icon-fontawesome">Fontawesome Icons</a></li>
                                                                <li><a href="icon-tabler">Tabler Icons</a></li>
                                                                <li><a href="icon-bootstrap">Bootstrap Icons</a></li>
                                                                <li><a href="icon-remix">Remix Icons</a></li>
                                                                <li><a href="icon-feather">Feather Icons</a></li>
                                                                <li><a href="icon-ionic">Ionic Icons</a></li>
                                                                <li><a href="icon-material">Material Icons</a></li>
                                                                <li><a href="icon-pe7">Pe7 Icons</a></li>
                                                                <li><a href="icon-simpleline">Simpleline Icons</a></li>
                                                                <li><a href="icon-themify">Themify Icons</a></li>
                                                                <li><a href="icon-weather">Weather Icons</a></li>
                                                                <li><a href="icon-typicon">Typicon Icons</a></li>
                                                                <li><a href="icon-flag">Flag Icons</a></li>
                                                            </ul>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li><a href="https://smarthr.co.in/demo/documentation/html">Documentation</a>
                                                </li>
                                                <li><a href="#">Change Log</a></li>
                                                <li class="submenu">
                                                    <a href="javascript:void(0);"><span>Multi Level</span><span
													class="menu-arrow"></span></a>
                                                    <ul>
                                                        <li><a href="javascript:void(0);">Multilevel 1</a></li>
                                                        <li class="submenu submenu-two">
                                                            <a href="javascript:void(0);">Multilevel 2<span
															class="menu-arrow inside-submenu"></span></a>
                                                            <ul>
                                                                <li><a href="javascript:void(0);">Multilevel 2.1</a></li>
                                                                <li class="submenu submenu-two submenu-three">
                                                                    <a href="javascript:void(0);">Multilevel 2.2<span
																	class="menu-arrow inside-submenu inside-submenu-two"></span></a>
                                                                    <ul>
                                                                        <li><a href="javascript:void(0);">Multilevel 2.2.1</a>
                                                                        </li>
                                                                        <li><a href="javascript:void(0);">Multilevel 2.2.2</a>
                                                                        </li>
                                                                    </ul>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li><a href="javascript:void(0);">Multilevel 3</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- /Horizontal Single -->

                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                <a href="#" class="btn btn-menubar btnFullscreen">
									<i class="ti ti-maximize"></i>
								</a>
                            </div>
                            <div class="dropdown me-2">
                                <a href="#" class="btn btn-menubar" data-bs-toggle="dropdown">
									<i class="ti ti-layout-grid-remove"></i>
								</a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <div class="card mb-0 border-0 shadow-none">
                                        <div class="card-header">
                                            <h4>Applications</h4>
                                        </div>
                                        <div class="card-body">
                                            <a href="calendar" class="d-block pb-2">
												<span class="avatar avatar-md bg-transparent-dark me-2"><i
														class="ti ti-calendar text-gray-9"></i></span>Calendar
											</a>
                                            <a href="todo" class="d-block py-2">
												<span class="avatar avatar-md bg-transparent-dark me-2"><i
														class="ti ti-subtask text-gray-9"></i></span>To Do
											</a>
                                            <a href="notes" class="d-block py-2">
												<span class="avatar avatar-md bg-transparent-dark me-2"><i
														class="ti ti-notes text-gray-9"></i></span>Notes
											</a>
                                            <a href="file-manager" class="d-block py-2">
												<span class="avatar avatar-md bg-transparent-dark me-2"><i
														class="ti ti-folder text-gray-9"></i></span>File Manager
											</a>
                                            <a href="kanban-view" class="d-block py-2">
												<span class="avatar avatar-md bg-transparent-dark me-2"><i
														class="ti ti-layout-kanban text-gray-9"></i></span>Kanban
											</a>
                                            <a href="invoices" class="d-block py-2 pb-0">
												<span class="avatar avatar-md bg-transparent-dark me-2"><i
														class="ti ti-file-invoice text-gray-9"></i></span>Invoices
											</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="me-2">
                                <a href="chat" class="btn btn-menubar position-relative">
									<i class="ti ti-message"></i>
									<span class="msg-status-dot"></span>
								</a>
                            </div>
                            <div class="me-2">
                                <a href="email" class="btn btn-menubar">
									<i class="ti ti-mail"></i>
								</a>
                            </div>
                            <div class="me-2 notification_item">
                                <a href="#" class="btn btn-menubar position-relative me-1" id="notification_popup" data-bs-toggle="dropdown">
									<i class="ti ti-bell"></i>
									<span class="notification-status-dot"></span>
								</a>
                                <div class="dropdown-menu dropdown-menu-end notification-dropdown p-4">
                                    <div class="d-flex align-items-center justify-content-between border-bottom p-0 pb-3 mb-3">
                                        <h4 class="notification-title">Notifications </h4>
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="text-primary fs-15 me-3 lh-1">Mark all as read</a>
                                            <div class="dropdown">
                                                <a href="javascript:void(0);" class="bg-white dropdown-toggle" data-bs-toggle="dropdown">
													<i class="ti ti-calendar-due me-1"></i>Today
												</a>
                                                <ul class="dropdown-menu mt-2 p-3">
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">
															This Week
														</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">
															Last Week
														</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">
															Last Month
														</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                 
                    <!-- <div class="noti-content">
                        <div class="d-flex flex-column">
                            <div class="border-bottom mb-3 pb-3">   
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="d-flex mb-3 align-items-center"> 
                                        <span class="avatar avatar-lg me-2 flex-shrink-0">
                                            <img src="<?php echo e(asset('assets/img/logo.svg')); ?>" alt="Profile">
                                        </span>
                                    
                                        <div class="flex-grow-1 clickit" 
                                            data-id="<?php echo e($notification->id); ?>" 
                                            data-redirect="<?php echo e($notification->data['redirect_to'] ?? '#'); ?>">
                                            <h6><?php echo e($notification->data['title'] ?? 'System Notification'); ?></h6>
                                            <p><?php echo $notification->data['message'] ?? ''; ?></p> 
                                            
                                            <small class="text-muted"><?php echo e($notification->created_at->diffForHumans()); ?></small>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <p class="text-center py-3 text-muted">No notifications found.</p>     
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>    
                            </div>
                        </div>
                    </div> -->

                                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('notification-refresh', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2858573689-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>

                                    <div class="d-flex p-0">
                                        <a href="#" class="btn btn-light w-100 me-2">Cancel</a>
                                        <a href="#" class="btn btn-primary w-100">View All</a>
                                    </div>
                                </div>
                         </div>
                            <div class="dropdown profile-dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
									<span class="avatar avatar-md online">
                                       <?php
                                            $employee = Auth::user();
                                        ?>
										<img src="<?php echo e($employee->profile?->avatar ? asset('storage/' . $employee->profile->avatar): asset('assets/img/profiles/avatar-12.jpg')); ?>" alt="Employee Image" class="img-fluid rounded-circle">
 
																	

									</span>
								</a>
                                <div class="dropdown-menu shadow-none">
                                    <div class="card mb-0">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-lg me-2 avatar-rounded">
												<img src="<?php echo e($employee->profile?->avatar ? asset('storage/' . $employee->profile->avatar): asset('assets/img/profiles/avatar-12.jpg')); ?>" alt="Employee Image">
												</span>
                                                <div>
                                                    <h5 class="mb-0"><?php echo e(Auth::user()->name); ?></h5>
                                                    <p class="fs-12 fw-medium mb-0"><a href="#" class="__cf_email__"><?php echo e(Auth::user()->email); ?></a></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                          <?php
                                                $id = Auth::user()->id;
                                                $encrypted = encrypt($id); 
                                            ?>
                                               <a class="dropdown-item d-inline-flex align-items-center p-0 py-2 <?php echo e(request()->routeIs('profiles.edit') ? 'active' : ''); ?>" href="<?php echo e(route('profiles.edit', $encrypted)); ?>"
                                                >Edit Profile
                                            <a class="dropdown-item d-inline-flex align-items-center p-0 py-2" href="business-settings">
												<i class="ti ti-settings me-1"></i>Settings
											</a>

                                            <a class="dropdown-item d-inline-flex align-items-center p-0 py-2" href="profile-settings">
												<i class="ti ti-circle-arrow-up me-1"></i>My Account
											</a>
                                            <a class="dropdown-item d-inline-flex align-items-center p-0 py-2" href="knowledgebase">
												<i class="ti ti-question-mark me-1"></i>Knowledge Base
											</a>
                                        </div>
                                       <div class="card-footer">
                                           
                                        
                                       <form action="<?php echo e(route('logout')); ?>" method="post"> 
                                        <?php echo csrf_field(); ?> 
                                        <button class="dropdown-item d-inline-flex align-items-center p-0 py-2 border-0 bg-transparent w-100" type="submit"> 
                                            <i class="ti ti-login me-2"></i>Logout 
                                        </button> 
                                    </form> 
                                  
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div class="dropdown mobile-user-menu">
                    <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="profile#">My Profile</a>
                        <a class="dropdown-item" href="profile-settings#">Settings</a>
                        
                                 <form action="<?php echo e(route('logout')); ?>" method="post"> 
                                        <?php echo csrf_field(); ?> 
                                        <button class="dropdown-item d-inline-flex align-items-center p-0 py-2 border-0 bg-transparent w-100" type="submit"> 
                                            <i class="ti ti-login me-2"></i>Logout 
                                        </button> 
                                    </form> 
                                  
                    </div>
                </div>
                <!-- /Mobile Menu -->

            </div>

        </div>
 
        
<?php $__env->startPush('specific_scripts'); ?>
<script>
// $(document).on("click", ".clickit", function(e) {
//     e.preventDefault();
    
//     const container = $(this);
//     const notification_id = container.data('id');
//     const redirectPath = container.data('redirect'); 
    
//     const baseUrl = window.APP_URL.replace(/\/$/, '');
//     const cleanPath = redirectPath.replace(/^\//, '');
//     const fullRedirectUrl = baseUrl + '/' + cleanPath;
    
//     $.ajax({
//         url: baseUrl + '/hide/notifications/' + notification_id,
//         type: 'PUT',
//         data: {
//             notification_id: notification_id,
//             _token: "<?php echo e(csrf_token()); ?>"
//         },
//         dataType: 'json',
//         success: function(response) {
//             if (response.success) {
//                 window.location.href = fullRedirectUrl;
//             }
//         },
//         error: function(xhr) {
//             console.error('Failed to update notification state:', xhr.responseText);
//             window.location.href = fullRedirectUrl;
//         }
//     });
// });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\ajil2\Downloads\hrms_laravel\resources\views/layouts/header.blade.php ENDPATH**/ ?>