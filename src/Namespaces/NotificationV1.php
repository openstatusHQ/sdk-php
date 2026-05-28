<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

use Openstatus\Sdk\Services\NotificationServiceClient;

final class NotificationV1
{
    public function __construct(public readonly NotificationServiceClient $notificationService)
    {
    }
}
