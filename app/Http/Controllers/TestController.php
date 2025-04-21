<?php

declare(strict_types=1);

namespace App\Http\Controllers;

final class TestController extends Controller
{
    public function __invoke(): array
    {
        return match (request()->input('type')) {
            'success' => [
                'status' => 200,
                'message' => 'Test successful',
            ],
            'not_found' => [
                'status' => 404,
                'message' => 'Page not found',
            ],
            default => [
                'status' => 400,
                'message' => 'Invalid type',
            ],
        };
    }
}
