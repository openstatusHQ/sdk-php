<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

final class StatusReport
{
    public function __construct(public readonly StatusReportV1 $v1)
    {
    }
}
