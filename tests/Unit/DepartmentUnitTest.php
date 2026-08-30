<?php

use App\Models\Department;
use App\Repositories\Eloquent\DepartmentRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

// Remove this if it is pointing to a basic Unit setup
// uses(Tests\TestCase::class);

// Ensure it uses the Feature TestCase and refreshes the database
// uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->repository = new DepartmentRepository;
});

// test('it fetches departments and stores them in cache', function () {

//     Department::create(['department_name' => 'HR']);
//     Department::create(['department_name' => 'IT']);
//     Department::create(['department_name' => 'Finance']);

//     // Act
//     $departments = $this->repository->getDepartment();

//     // Assert
//     expect($departments)->toHaveCount(3);
//     expect(Cache::has('departments.all'))->toBeTrue();
// });

// test('it update and clear cache', function () {
//     $department = Department::create(['department_name' => 'HR']);
//     Cache::put('departments.all', collect([$department]));
//     $updatedData = ['department_name' => 'Human Resources'];

//     $updatedDepartment = $this->repository->updateDepartment($department, $updatedData);
//     $this->assertDatabaseHas('departments', [
//         'id' => $department->id,
//         'department_name' => 'Human Resources',
//     ]);
//     expect($updatedDepartment->department_name)->toBe('Human Resources');

//     expect(Cache::has('departments.all'))->toBeTrue();
// });

// test('it delete the current department', function () {
//     $department = Department::create(['department_name' => 'HR']);
//     Cache::put('departments.all', collect([$department]));

//     $deletedDepartment = $this->repository->destroyDepartment($department);

//     expect($deletedDepartment)->toBeInstanceOf(Department::class);

//     $this->assertSoftDeleted('departments', ['id' => $department->id]);

//     expect(Cache::has('departments.all'))->toBeTrue();
// });
