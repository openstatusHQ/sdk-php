<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

use Openstatus\Sdk\Services\MonitorServiceClient;

final class MonitorV1
{
    public function __construct(public readonly MonitorServiceClient $monitorService)
    {
    }
}
