<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

final class StatusPage
{
    public function __construct(public readonly StatusPageV1 $v1)
    {
    }
}
