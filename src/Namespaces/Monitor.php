<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

final class Monitor
{
    public function __construct(public readonly MonitorV1 $v1)
    {
    }
}
