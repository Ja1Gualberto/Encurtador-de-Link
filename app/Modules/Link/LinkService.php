<?php

namespace App\Modules\Link;

use Illuminate\Support\Facades\Auth;

class LinkService
{
    public function __construct(
        private LinkRepository $linkRepo,
    ){}

    public function listarLinks()
    {
      $user_id = Auth::user()->id;
      $teste = $this->linkRepo->getLinks($user_id);
      
      return $teste;
    }

    public function cadastrar(array $body)
    {
      $user = Auth::user()->id;
      
    }
}
