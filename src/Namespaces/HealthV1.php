<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

use Openstatus\Sdk\Services\HealthServiceClient;

final class HealthV1
{
    public function __construct(public readonly HealthServiceClient $healthService)
    {
    }
}
