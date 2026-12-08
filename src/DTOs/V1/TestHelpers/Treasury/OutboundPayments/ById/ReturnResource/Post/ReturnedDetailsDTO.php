<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundPayments\ById\ReturnResource\Post;

/**
 * returned_details_params
 *
 * Optional hash to set the return code.
 */
final class ReturnedDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\V1\TestHelpers\Treasury\OutboundPayments\ById\ReturnResource\Post\ReturnedDetails\DetailsCodeEnum $code;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = \StripeSDK\Enums\V1\TestHelpers\Treasury\OutboundPayments\ById\ReturnResource\Post\ReturnedDetails\DetailsCodeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
