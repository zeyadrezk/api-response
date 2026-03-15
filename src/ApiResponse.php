<?php

namespace Zeyadrezk\ApiResponse;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;
use Symfony\Component\HttpFoundation\Response;

final class ApiResponse
{
    public static function success(
        mixed $data = [],
        ?string $message = null,
        int $statusCode = Response::HTTP_OK,
        ?array $meta = null,
    ): JsonResponse {
        if ($data instanceof ResourceCollection && $data->resource instanceof AbstractPaginator) {
            $resolved = $data->response()->getData(true);

            return response()->json([
                self::key('status') => true,
                self::key('status_code') => $statusCode,
                self::key('message') => $message,
                self::key('data') => $resolved['data'],
                self::key('pagination') => $resolved['meta'] ?? [],
                ...($meta !== null ? [self::key('meta') => $meta] : []),
            ], $statusCode);
        }

        return response()->json([
            self::key('status') => true,
            self::key('status_code') => $statusCode,
            self::key('message') => $message,
            self::key('data') => $data,
            ...($meta !== null ? [self::key('meta') => $meta] : []),
        ], $statusCode);
    }

    public static function error(
        ?string $message = null,
        int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR,
        ?array $meta = null,
    ): JsonResponse {
        return response()->json([
            self::key('status') => false,
            self::key('status_code') => $statusCode,
            self::key('message') => $message,
            ...($meta !== null ? [self::key('meta') => $meta] : []),
        ], $statusCode);
    }

    public static function validationError(
        array $errors,
        ?string $message = 'Validation failed',
        int $statusCode = Response::HTTP_UNPROCESSABLE_ENTITY,
        ?array $meta = null,
    ): JsonResponse {
        return response()->json([
            self::key('status') => false,
            self::key('status_code') => $statusCode,
            self::key('message') => $message,
            self::key('errors') => $errors,
            ...($meta !== null ? [self::key('meta') => $meta] : []),
        ], $statusCode);
    }

    protected static function key(string $name): string
    {
        return config("api-response.keys.{$name}", $name);
    }
}
