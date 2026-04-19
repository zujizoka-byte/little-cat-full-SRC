<?php

namespace App\Queue\Failed;

use Illuminate\Database\QueryException;
use Illuminate\Queue\Failed\DatabaseUuidFailedJobProvider;
use Illuminate\Support\Facades\Date;

/**
 * Tránh crash khi cùng một job UUID bị ghi failed 2 lần đồng thời (race).
 *
 * @see https://github.com/laravel/framework/issues/53230
 */
class InsertOrIgnoreUuidFailedJobProvider extends DatabaseUuidFailedJobProvider
{
    /**
     * {@inheritdoc}
     */
    public function log($connection, $queue, $payload, $exception)
    {
        $uuid = json_decode($payload, true)['uuid'];

        $row = [
            'uuid' => $uuid,
            'connection' => $connection,
            'queue' => $queue,
            'payload' => $payload,
            'exception' => (string) mb_convert_encoding($exception, 'UTF-8'),
            'failed_at' => Date::now(),
        ];

        try {
            $this->getTable()->insertOrIgnore($row);
        } catch (QueryException $e) {
            if ($this->isDuplicateFailedJobUuid($e)) {
                return $uuid;
            }

            throw $e;
        }

        return $uuid;
    }

    protected function isDuplicateFailedJobUuid(QueryException $e): bool
    {
        $msg = strtolower($e->getMessage());

        return str_contains($msg, 'duplicate')
            || str_contains($msg, 'unique')
            || str_contains($msg, 'failed_jobs_uuid_unique')
            || ($e->errorInfo[0] ?? '') === '23000';
    }
}
