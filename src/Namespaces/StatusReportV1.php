<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

use Openstatus\Sdk\Services\StatusReportServiceClient;

final class StatusReportV1
{
    public function __construct(public readonly StatusReportServiceClient $statusReportService)
    {
    }
}
