<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PortalPaymentMethodUpdate extends DTO
{
    #[Required]
    public bool $enabled;

    #[Length(max: 5000), NullableField]
    public ?string $payment_method_configuration;
}
