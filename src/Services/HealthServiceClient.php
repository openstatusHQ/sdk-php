<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Services;

use Openstatus\Health\V1\CheckRequest;
use Openstatus\Health\V1\CheckResponse;
use Openstatus\Sdk\Transport\JsonTransport;

final class HealthServiceClient
{
    private const FQN = 'openstatus.health.v1.HealthService';

    public function __construct(private readonly JsonTransport $transport)
    {
    }

    /**
     * @param array<string, string> $headers
     */
    public function check(CheckRequest $request, array $headers = []): CheckResponse
    {
        return $this->transport->call(self::FQN, 'Check', $request, CheckResponse::class, $headers);
    }
}
