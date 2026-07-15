<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface RepositoryInterface
{
    public function allForUser(int $userId): Collection;

    public function find(int $id): ?Model;

    /** @param array<string,mixed> $data */
    public function create(array $data): Model;

    /** @param array<string,mixed> $data */
    public function update(Model $model, array $data): Model;

    public function delete(Model $model): bool;
}
