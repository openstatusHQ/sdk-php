<?php

declare(strict_types=1);

namespace Openstatus\Sdk\Tests\Support;

use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class MockHttpClient implements ClientInterface
{
    public ?RequestInterface $lastRequest = null;

    public function __construct(
        private readonly ResponseInterface|ClientExceptionInterface $responseOrError,
    ) {
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->lastRequest = $request;
        if ($this->responseOrError instanceof ClientExceptionInterface) {
            throw $this->responseOrError;
        }
        return $this->responseOrError;
    }
}
