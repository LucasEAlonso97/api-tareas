<?php
declare(strict_types=1);

namespace App;

final class HttpException extends \RuntimeException
{
    public function __construct(int $status, string $message, public readonly array $details = [])
    {
        parent::__construct($message, $status);
    }
}

final class Http
{
    public static function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        if ($status !== 204) {
            echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        }
    }

    /** Lee y decodifica el cuerpo JSON del request. */
    public static function body(): array
    {
        $raw = file_get_contents('php://input') ?: '';
        if ($raw === '') {
            return [];
        }
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            throw new HttpException(400, 'El cuerpo debe ser un JSON válido');
        }
        return $data;
    }
}
