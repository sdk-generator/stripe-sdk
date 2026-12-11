<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Forwarding\Requests\Post\Request;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\Forwarding\Requests\Post\Request\RequestsHeadersDTO> */
final class RequestsHeadersArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\Forwarding\Requests\Post\Request\RequestsHeadersDTO::class;
}
