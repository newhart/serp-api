<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Exception;

abstract class BaseService
{
    /**
     * Log success action
     */
    protected function logSuccess(string $action, string $entity, $id = null): void
    {
        Log::info("Success: {$action} {$entity}", [
            'entity_id' => $id,
            'user_id' => auth()->id() ?? null,
            'timestamp' => now()
        ]);
    }

    /**
     * Log error action
     */
    protected function logError(string $action, string $entity, Exception $exception, $id = null): void
    {
        Log::error("Error: {$action} {$entity}", [
            'entity_id' => $id,
            'user_id' => auth()->id() ?? null,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
            'timestamp' => now()
        ]);
    }

    /**
     * Handle service exceptions
     */
    protected function handleException(Exception $exception, string $action, string $entity): void
    {
        $this->logError($action, $entity, $exception);
        
        throw $exception;
    }
}