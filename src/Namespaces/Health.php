<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

final class Health
{
    public function __construct(public readonly HealthV1 $v1)
    {
    }
}
