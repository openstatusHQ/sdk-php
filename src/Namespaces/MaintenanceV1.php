<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

use Openstatus\Sdk\Services\MaintenanceServiceClient;

final class MaintenanceV1
{
    public function __construct(public readonly MaintenanceServiceClient $maintenanceService)
    {
    }
}
