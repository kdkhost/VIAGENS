<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;

class ApiResponder
{
    public static function success(string $message = 'Operacao realizada com sucesso.', array $data = [], int $status = 200): JsonResponse
    {
        if (isset($data['redirect']) && is_string($data['redirect'])) {
            $data['redirect'] = self::normalizeLocalRedirect($data['redirect']);
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    public static function error(string $message = 'Descricao do erro.', array $errors = [], int $status = 422): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }

    public static function warning(string $message = 'Mensagem de aviso.', int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => 'warning',
            'message' => $message,
        ], $status);
    }

    public static function info(string $message = 'Mensagem informativa.', int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => 'info',
            'message' => $message,
        ], $status);
    }

    private static function normalizeLocalRedirect(string $value): string
    {
        $parts = parse_url($value);
        $host = $parts['host'] ?? null;

        if (! $host || ! in_array($host, ['127.0.0.1', 'localhost', request()->getHost()], true)) {
            return $value;
        }

        return ($parts['path'] ?? '/')
            .(isset($parts['query']) ? '?'.$parts['query'] : '')
            .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }
}
