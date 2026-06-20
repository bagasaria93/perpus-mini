<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseService
{
    abstract protected function getModel(): string;

    public function getAll(): Collection
    {
        return $this->getModel()::all();
    }

    public function findById(int $id): Model
    {
        return $this->getModel()::findOrFail($id);
    }

    public function hapus(int $id): bool
    {
        $model = $this->findById($id);
        return $model->delete();
    }

    public function paginasi(int $perPage = 10): LengthAwarePaginator
    {
        return $this->getModel()::paginate($perPage)->withQueryString();
    }
}
