<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface EmployeeRepositoryInterface
{
    //
    public function permissions();

    public function activeDepartments();

    public function employees();

    public function getRoles();

    public function getDeptBasedDesignation($id);

    public function storeEmployee(array $data);

    public function find(int $id);

    public function updateEmployee(User $user, array $data);

    public function destroyEmployee(User $user);

    public function totalEmployees();

    public function activeEmployees();

    public function inactiveEmployees();

    public function findWithRelations(string $id, array $relations): ?User;

    public function updateProfileTransaction(User $employee, array $data);
}
