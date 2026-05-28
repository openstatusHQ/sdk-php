<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

final class Maintenance
{
    public function __construct(public readonly MaintenanceV1 $v1)
    {
    }
}
