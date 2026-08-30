<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $projectCreate = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'project_create',
            'description' => 'permission to create project',
        ]);
        $projectRead = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'project_read',
            'description' => 'permission to read project',
        ]);

        $projectWrite = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'project_write',
            'description' => 'permission to write project',
        ]);

        $projectDelete = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'project_delete',
            'description' => 'permission to delete Project',
        ]);
        $projectImport = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'project_import',
            'description' => 'permission to import project',
        ]);

        $projectExport = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'project_export',
            'description' => 'permission to export project',
        ]);

        $projectAll = Permission::firstOrCreate([
            'display_name' => 'Projects',
            'name' => 'project_all',
            'description' => 'permission to perform all project operations',

        ]);

        $createEmployee = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'employee_create',
            'description' => 'permission to create',
        ]);

        $readEmployee = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'employee_read',
            'description' => 'permission to read',
        ]);

        $writeEmployee = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'employee_write',
            'description' => 'permission to write',
        ]);

        $deleteEmployee = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'employee_delete',
            'description' => 'permission to delete',
        ]);

        $importEmployee = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'employee_import',
            'description' => 'permission to import',
        ]);
        $exportEmployee = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'employee_export',
            'description' => 'permission to export',
        ]);

        $allEmployee = Permission::firstOrCreate([
            'display_name' => 'Employees',
            'name' => 'employee_all',
            'description' => 'permission to all designation operations',
        ]);

        $createAttendence = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'attendence_create',
            'description' => 'permission to create Attendence ',
        ]);

        $readAttendence = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'attendence_read',
            'description' => 'permission to read Attendence',
        ]);
        $WriteAttendence = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'attendence_write',
            'description' => 'permission to write Attendence',

        ]);
        $deleteAttendence = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'attendence_delete',
            'description' => 'permission to Delete Attendence',
        ]);

        $importAttendence = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'attendence_import',
            'description' => 'permission to import Attendence',
        ]);
        $exportAttendence = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'attendence_export',
            'description' => 'permission to export Attendence data',
        ]);
        $allAttendence = Permission::firstOrCreate([
            'display_name' => 'Attendence',
            'name' => 'attendence_all',
            'description' => 'permission to use all attendence function',

        ]);

        $createJob = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'job_create',
            'description' => 'permission to create job',
        ]);

        $readJob = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'job_read',
            'description' => 'permission to read job',
        ]);

        $writeJob = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'job_write',
            'description' => 'permission to write job',
        ]);

        $deleteJob = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'job_delete',
            'description' => 'permission to delete job',
        ]);

        $importJob = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'job_import',
            'description' => 'permission to import job',
        ]);

        $exportJob = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'job_export',
            'description' => 'permission to export job',
        ]);

        $allJob = Permission::firstOrCreate([
            'display_name' => 'Jobs',
            'name' => 'job_all',
            'description' => 'permission for all job operations',
        ]);
        $assetCreate = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'asset_create',
            'description' => 'permission to create time',
        ]);
        $assetRead = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'asset_read',
            'description' => 'permssion to read asset',
        ]);

        $assetWrite = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'asset_write',
            'description' => 'permission to write asset',
        ]);

        $assetDelete = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'asset_delete',
            'description' => 'permission to delete asset',
        ]);

        $assetImport = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'asset_import',
            'description' => 'permission to import asset',
        ]);

        $assetExport = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'asset_export',
            'description' => 'permission to export asset',
        ]);

        $assetAll = Permission::firstOrCreate([
            'display_name' => 'Assets',
            'name' => 'asset_all',
            'description' => 'permission to perform all opertion',

        ]);
        $chatCreate = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'chat_create',
            'description' => 'permission to create chat',
        ]);
        $chatRead = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'chat_read',
            'description' => 'permssion to read chat',
        ]);

        $chatWrite = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'chat_write',
            'description' => 'permission to write chat',
        ]);

        $chatDelete = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'chat_delete',
            'description' => 'used to delete chat',
        ]);

        $chatImport = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'chat_import',
            'description' => 'permission to import chat',
        ]);

        $chatExport = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'chat_export',
            'description' => 'permission to export chat',
        ]);

        $chatAll = Permission::firstOrCreate([
            'display_name' => 'Chat',
            'name' => 'chat_all',
            'description' => 'permission to perform all chat options',

        ]);

        $clientCreate = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'client_create',
            'description' => 'permision to create client',
        ]);
        $clientRead = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'client_read',
            'description' => 'permission to read client',
        ]);

        $clientWrite = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'client_write',
            'description' => 'permission to write client',
        ]);

        $clientDelete = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'client_delete',
            'description' => 'permission to create client',
        ]);

        $clientImport = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'client_import',
            'description' => 'permission to import client',
        ]);

        $clientExport = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'client_export',
            'description' => 'permission to export client',
        ]);

        $clientAll = Permission::firstOrCreate([
            'display_name' => 'Clients',
            'name' => 'client_all',
            'description' => 'permission to perform all client operation',
        ]);

        $createHoliday = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'holiday_create',
            'description' => 'permission to create holiday ',
        ]);

        $readHoliday = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'holiday_read',
            'description' => 'permission to read holiday',
        ]);
        $WriteHoliday = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'holiday_write',
            'description' => 'permission to write holiday',

        ]);
        $deleteHoliday = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'holiday_delete',
            'description' => 'permission to Delete holiday',
        ]);

        $importHoliday = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'holiday_import',
            'description' => 'permission to import holiday',
        ]);
        $exportHoliday = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'holiday_export',
            'description' => 'permission to export holiday data',
        ]);
        $allHoliday = Permission::firstOrCreate([
            'display_name' => 'Holiday',
            'name' => 'holiday_all',
            'description' => 'permission to all holiday data',

        ]);
        $leaveCreate = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'leave_create',
            'description' => 'permission to create leave',
        ]);
        $leaveRead = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'leave_read',
            'description' => 'permission to read leave',
        ]);

        $leaveWrite = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'leave_write',
            'description' => 'permission to write leave',
        ]);

        $leaveDelete = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'leave_delete',
            'description' => 'permission to delete leave',
        ]);

        $leaveImport = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'leave_import',
            'description' => 'permission to import leave',
        ]);

        $leaveExport = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'leave_export',
            'description' => 'permission to export leave',
        ]);

        $LeaveAll = Permission::firstOrCreate([
            'display_name' => 'Leaves',
            'name' => 'leave_all',
            'description' => 'permission on all leave functions',
        ]);

        $projectCreate = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'project_create',
            'description' => 'permission to create project',
        ]);
        $projectRead = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'project_read',
            'description' => 'permission to read project',
        ]);

        $projectWrite = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'project_write',
            'description' => 'permission to write project',
        ]);

        $projectDelete = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'project_delete',
            'description' => 'permission to delete Project',
        ]);
        $projectImport = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'project_import',
            'description' => 'permission to import project',
        ]);

        $projectExport = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'project_export',
            'description' => 'permission to export project',
        ]);

        $projectAll = Permission::firstOrCreate([
            'display_name' => 'Projects',
            'name' => 'project_all',
            'description' => 'permission to perform all project operations',

        ]);
        $taskCreate = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'task_create',
            'description' => 'permission to create task',
        ]);
        $taskRead = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'task_read',
            'description' => 'permission to read task',
        ]);

        $taskWrite = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'task_write',
            'description' => 'permission to write task',
        ]);

        $taskDelete = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'task_delete',
            'description' => 'permission to delete task',
        ]);
        $taskImport = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'task_import',
            'description' => 'permission to import task',
        ]);

        $taskExport = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'task_export',
            'description' => 'permission to export task',
        ]);

        $taskAll = Permission::firstOrCreate([
            'display_name' => 'Tasks',
            'name' => 'task_all',
            'description' => 'permission to perform all task function',

        ]);
        $timeCreate = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'time_create',
            'description' => 'permission to create time',
        ]);
        $timeRead = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'time_read',
            'description' => 'permission to read timesheet',
        ]);

        $timeWrite = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'time_write',
            'description' => 'permission to write timesheet',
        ]);

        $timeDelete = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'time_delete',
            'description' => 'permission to delete time',
        ]);
        $timeImport = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'time_import',
            'description' => 'permission to import time',
        ]);

        $timeExport = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'time_export',
            'description' => 'permission to export time',
        ]);

        $timeAll = Permission::firstOrCreate([
            'display_name' => 'Timesheets',
            'name' => 'time_all',
            'description' => 'permission to perform all timesheet functions',

        ]);
        $createDepartment = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'department_create',
            'description' => 'permission to create department',
        ]);

        $readDepartment = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'department_read',
            'description' => 'permission to read deparment',
        ]);
        $writeDepartment = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'department_write',
            'description' => 'permission to write department',

        ]);

        $deleteDepartment = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'department_delete',
            'description' => 'permission to delete department',

        ]);

        $importDeparment = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'department_import',
            'description' => 'permission to import department',
        ]);

        $exportDepartment = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'department_export',
            'description' => 'permission to export employees',

        ]);

        $departmentAll = Permission::firstOrCreate([
            'display_name' => 'Deparments',
            'name' => 'department_all',
            'description' => 'permission for all department operation',
        ]);
        $createDesignation = Permission::firstOrCreate([
            'display_name' => 'Create',
            'name' => 'designation_create',
            'description' => 'permission to create',
        ]);

        $readDesignation = Permission::firstOrCreate([
            'display_name' => 'Read',
            'name' => 'designation_read',
            'description' => 'permission to read',
        ]);

        $writeDesignation = Permission::firstOrCreate([
            'display_name' => 'Write',
            'name' => 'designation_write',
            'description' => 'permission to write',
        ]);

        $deleteDesignation = Permission::firstOrCreate([
            'display_name' => 'Delete',
            'name' => 'designation_delete',
            'description' => 'permission to delete',
        ]);

        $importDesignation = Permission::firstOrCreate([
            'display_name' => 'Import',
            'name' => 'designation_import',
            'description' => 'permission to import',
        ]);
        $exportDesignation = Permission::firstOrCreate([
            'display_name' => 'Export',
            'name' => 'designation_export',
            'description' => 'permission to export',
        ]);

        $allDesignation = Permission::firstOrCreate([
            'display_name' => 'Designations',
            'name' => 'designation_all',
            'description' => 'permission to all designation operations',
        ]);

        $admin = Role::where('name', 'superAdmin')->first();

        if ($admin) {
            $admin->permissions()->sync([$createAttendence, $readAttendence, $WriteAttendence, $deleteAttendence, $importAttendence, $exportAttendence, $allAttendence,
                $createJob, $readJob, $writeJob, $deleteJob, $importJob, $exportJob, $allJob,
                $assetRead, $assetWrite, $assetCreate, $assetDelete, $assetImport, $assetExport, $assetAll,
                $chatRead, $chatWrite, $chatCreate, $chatDelete, $chatImport, $chatExport, $chatAll,
                $clientRead, $clientWrite, $clientCreate, $clientDelete, $clientImport, $clientExport, $clientAll,
                $createHoliday, $readHoliday, $WriteHoliday, $deleteHoliday, $importHoliday, $exportHoliday, $allHoliday,
                $leaveRead, $leaveWrite, $leaveCreate, $leaveDelete, $leaveImport, $leaveExport, $LeaveAll,
                $projectRead, $projectWrite, $projectCreate, $projectDelete, $projectImport, $projectExport, $projectAll,
                $taskRead, $taskWrite, $taskCreate, $taskDelete, $taskImport, $taskExport, $taskAll,
                $timeRead, $timeWrite, $timeCreate, $timeDelete, $timeImport, $timeExport, $timeAll,
                $createEmployee, $readEmployee, $writeEmployee, $deleteEmployee, $importEmployee, $exportEmployee, $allEmployee,
                $projectRead, $projectWrite, $projectCreate, $projectDelete, $projectImport, $projectExport, $projectAll,
                $createDepartment, $writeDepartment, $readDepartment, $deleteDepartment, $importDeparment, $exportDepartment, $departmentAll,
                $createDesignation, $readDesignation, $writeDesignation, $deleteDesignation, $importDesignation, $exportDesignation, $allDesignation,

            ]);
        }
    }
}
