<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\BaseInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * @template TModel of Model
 *
 * @implements BaseInterface<TModel>
 */
abstract class BaseRepository implements BaseInterface
{
    /**
     * @return Builder<TModel>
     */
    abstract protected function query(): Builder;

    /**
     * @return Collection<int, TModel>
     */
    final public function all(): Collection
    {
        return $this->query()->get();
    }

    /**
     * @return TModel|null
     */
    final public function findById(int|string $id): ?Model
    {
        return $this->query()->whereKey($id)->first();
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    final public function create(array $attributes): Model
    {
        return $this->query()->create($attributes);
    }

    /**
     * @param  TModel  $model
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    final public function update(Model $model, array $attributes): Model
    {
        $model->fill($attributes);
        $model->save();

        return $model;
    }

    /**
     * @param  TModel  $model
     */
    final public function delete(Model $model): bool
    {
        return $model->delete() ?? false;
    }
}
