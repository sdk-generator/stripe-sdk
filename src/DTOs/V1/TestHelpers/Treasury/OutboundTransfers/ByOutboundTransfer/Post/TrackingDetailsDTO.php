<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\Post;

/**
 * tracking_details_params
 *
 * Details about network-specific tracking information.
 */
final class TrackingDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\Post\TrackingDetails\DetailsAchDTO $ach;
    public \StripeSDK\Enums\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\Post\TrackingDetails\DetailsTypeEnum $type;
    public \StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\Post\TrackingDetails\DomesticWireDTO $us_domestic_wire;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\TestHelpers\Treasury\OutboundTransfers\ByOutboundTransfer\Post\TrackingDetails\DetailsTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
