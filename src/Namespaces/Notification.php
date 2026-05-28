<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Namespaces;

final class Notification
{
    public function __construct(public readonly NotificationV1 $v1)
    {
    }
}
