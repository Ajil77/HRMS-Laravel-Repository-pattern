<?php

namespace App\Repositories\Contracts;

interface AuthRepositoryInterface
{
    //
    public function findByEmail(string $email);

    public function logout();

    public function findByToken(string $token);

    public function update(int $userId, array $data);
}
