<?php

namespace App\Deployment\Cloud;

use App\Deployment\Controller\ContinuousDeploymentException;

final readonly class LaravelCloudIssuanceQueueCoverage
{
    public function __construct(private LaravelCloudClient $cloud) {}

    /**
     * @param  array<string, mixed>  $runtime
     * @return array{connection: string, queues: list<string>}
     */
    public function check(string $environmentId, array $runtime): array
    {
        $connection = $runtime['connection'] ?? null;
        $onDemand = $runtime['on_demand'] ?? null;
        $reserve = $runtime['reserve'] ?? null;

        if (! is_string($connection) || trim($connection) === ''
            || ! is_string($onDemand) || trim($onDemand) === ''
            || ! is_string($reserve) || trim($reserve) === '') {
            throw new ContinuousDeploymentException('Could not determine the deployed issuance queues and queue connection.');
        }

        $required = array_values(array_unique([$onDemand, $reserve]));
        $covered = [];

        foreach ($this->cloud->json('instance:list', [$environmentId, '--fields=id,paused,queueStatus']) as $instance) {
            if (! is_array($instance) || ! is_string($instance['id'] ?? null)
                || ($instance['paused'] ?? false) === true || ($instance['queueStatus'] ?? null) === 'paused') {
                continue;
            }

            foreach ($this->cloud->json('background-process:list', [$instance['id'], '--fields=type,processes,queue,connection']) as $worker) {
                if (! is_array($worker) || ($worker['type'] ?? null) !== 'worker'
                    || (int) ($worker['processes'] ?? 0) < 1
                    || ($worker['connection'] ?? $connection) !== $connection
                    || ! is_string($worker['queue'] ?? null)) {
                    continue;
                }

                $covered = array_merge($covered, array_map(trim(...), explode(',', $worker['queue'])));
            }
        }

        $missing = array_diff($required, $covered);
        if ($missing !== []) {
            throw new ContinuousDeploymentException(sprintf(
                'Issuance queue worker coverage is missing on [%s] for [%s].',
                $connection,
                implode(', ', $missing),
            ));
        }

        return ['connection' => $connection, 'queues' => $required];
    }
}
