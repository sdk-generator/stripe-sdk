<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail\Post;

/**
 * failure_details_param
 *
 * Details about a failed InboundTransfer.
 */
final class FailureDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Code\FailureDetailsEnum $code;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = \StripeSDK\Enums\Code\FailureDetailsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
