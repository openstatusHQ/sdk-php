<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Exception;

final class ConnectErrorDetail
{
    public function __construct(
        public readonly string $type,
        public readonly string $value,
        public readonly ?string $debug = null,
    ) {
    }
}
