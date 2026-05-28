<?php

// No-op stubs for transitive descriptor initialisers referenced by the
// buf-generated Openstatus metadata. The buf.build/protocolbuffers/php plugin
// cannot compile buf.validate (closed enum) so the archive ships without those
// classes. Annotations carry no wire data; stubs are sufficient for JSON I/O.

declare(strict_types=1);

namespace GPBMetadata\Buf\Validate {
    final class Validate
    {
        public static function initOnce(): void
        {
        }
    }
}

namespace GPBMetadata\Gnostic\Openapi\V3 {
    final class Annotations
    {
        public static function initOnce(): void
        {
        }
    }
}
