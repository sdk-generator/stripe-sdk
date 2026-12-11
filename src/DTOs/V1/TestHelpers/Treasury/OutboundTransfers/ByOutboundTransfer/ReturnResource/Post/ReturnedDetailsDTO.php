<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\ReturnResource\Post;

/**
 * returned_details_params
 *
 * Details about a returned OutboundTransfer.
 */
final class ReturnedDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Code\ReturnedStatusEnum $code;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = \StripeSDK\Enums\Code\ReturnedStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
