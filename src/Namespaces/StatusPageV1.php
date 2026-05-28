<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

use Openstatus\Sdk\Services\StatusPageServiceClient;

final class StatusPageV1
{
    public function __construct(public readonly StatusPageServiceClient $statusPageService)
    {
    }
}
