<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
  protected function jsonSuccess(mixed $data = null, string $message = '', int $status = 200): JsonResponse
  {
    return response()->json(['success' => true, 'message' => $message, 'data' => $data], $status);
  }

  protected function jsonError(string $message, int $status = 422, mixed $data = null): JsonResponse
  {
    return response()->json(['success' => false, 'message' => $message, 'data' => $data], $status);
  }
}
