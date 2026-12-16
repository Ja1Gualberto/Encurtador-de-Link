<?php

namespace App\Modules\_BaseRepository;

use Carbon\CarbonImmutable;
use Generator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\MySqlConnection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use LogicException;
use Pdo\Mysql;
use stdClass;

class RepositoryBase implements ICrudBase
{
  /**
   * @return array{0: string, 1: string}
   */
  public static function periodoMensal(int $mes, int $ano): array
  {
    $inicio = CarbonImmutable::createFromDate($ano, $mes, 1);

    return [$inicio->toDateString(), $inicio->endOfMonth()->toDateString()];
  }

  public static function dbExtra(): string
  {
    return DB::connection('mysql')->getDatabaseName();
  }

  public static function dbGdop(): string
  {
    return DB::connection('db_gdop')->getDatabaseName();
  }

  public static function dbSgp(): string
  {
    return DB::connection('db_sgp')->getDatabaseName();
  }

  public static function dbSipe(): string
  {
    return DB::connection('db_sipe')->getDatabaseName();
  }

  /**
   * @param array<int|string, mixed> $variaveis
   * @return array<int, stdClass>
   */
  public static function sql(Model $model, string $consulta, array $variaveis = []): array
  {
    return $model->getConnection()->select($consulta, $variaveis);
  }

  /**
   * Consuma o cursor por inteiro antes de consultar novamente a mesma conexão MySQL.
   *
   * @return LazyCollection<int, stdClass>
   */
  public static function cursorSemBuffer(Builder $query): LazyCollection
  {
    return LazyCollection::make(static function () use ($query): Generator {
      $connection = $query->getConnection();
      if (! $connection instanceof MySqlConnection) {
        throw new LogicException('O cursor sem buffer exige uma conexão MySQL.');
      }

      $pdo = $connection->getReadPdo();
      $buffer = $pdo->getAttribute(Mysql::ATTR_USE_BUFFERED_QUERY);
      $pdo->setAttribute(Mysql::ATTR_USE_BUFFERED_QUERY, false);

      try {
        yield from $query->cursor();
      } finally {
        $pdo->setAttribute(Mysql::ATTR_USE_BUFFERED_QUERY, $buffer);
      }
    });
  }

  /**
   * @template TModel of Model
   *
   * @param TModel $model
   * @param array<string, mixed> $data
   * @return TModel
   */
  public function create(Model $model, array $data): Model
  {
    $novo = $model->newInstance($data);
    $novo->save();
    return $novo;
  }

  /**
   * @template TModel of Model
   *
   * @param TModel $model
   * @param array<string, mixed> $data
   * @return TModel
   */
  public function update(Model $model, int $id, array $data): Model
  {
    /** @var TModel $upd */
    $upd = $model->newQuery()->findOrFail($id);
    $upd->update($data);
    return $upd;
  }

  /**
   * Atualiza os dados apenas se houver alguma alteração,
   * recebendo a instância do model já carregada da memória.
   *
   * @template TModel of Model
   *
   * @param TModel $instance
   * @param array<string, mixed> $data
   * @return TModel
   */
  public function updateInstanceIfDifferent(Model $instance, array $data): Model
  {
    $instance->fill($data);

    if ($instance->isDirty()) {
      $instance->save();
    }

    return $instance;
  }

  public function delete(Model $model, int $id): int
  {
    return $model->destroy($id);
  }
}
