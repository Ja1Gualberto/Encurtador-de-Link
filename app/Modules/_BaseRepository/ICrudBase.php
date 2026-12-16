<?php

namespace App\Modules\_BaseRepository;

use Illuminate\Database\Eloquent\Model;

interface ICrudBase
{
  /**
   * @template TModel of Model
   *
   * @param TModel $model
   * @param array<string, mixed> $data
   * @return TModel
   */
  public function create(Model $model, array $data): Model;

  /**
   * @template TModel of Model
   *
   * @param TModel $model
   * @param array<string, mixed> $data
   * @return TModel
   */
  public function update(Model $model, int $id, array $data): Model;

  public function delete(Model $model, int $id): int;

  /**
   * @template TModel of Model
   *
   * @param TModel $instance
   * @param array<string, mixed> $data
   * @return TModel
   */
  public function updateInstanceIfDifferent(Model $instance, array $data): Model;
}
