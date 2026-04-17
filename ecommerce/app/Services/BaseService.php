<?php

namespace App\Services;

abstract class BaseService
{
    protected $repository;

    public function list(int $perPage = 10)
    {
        return $this->repository->all();
    }

    public function getRepository()
    {
        return $this->repository;
    }
}
