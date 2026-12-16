<?php

namespace App\Modules\Link;

use App\Modules\_BaseRepository\RepositoryBase;

class LinkRepository implements LinkInterface
{
  public function __construct(
    private LinkModel $model,
    private RepositoryBase $base,
  ){}
  
  //TODO Crud de Link
  
  public function getLinks(int $user_id)
  {
    return $this->model->newQuery()->where('link.user_id', $user_id)->orderBy('link.data', 'asc');
  }
  
  public function create(array $body): LinkModel
  {
    return $this->base->create($this->model, $body);
  }
  
  // public function update(array $body): LinkModel
  // {
    
  // }
  
  // public function delete(array $body): LinkModel
  // {
    
  // }
  
  // public function update(int $id): LinkModel
  // {
    
  // }
}
