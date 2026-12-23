<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type56;

final class PaymentPagesCheckoutSessionBrandingSettingsIcon extends DTO
{
    #[Length(max: 5000)]
    public string $file;

    #[Required]
    public Type56 $type;

    #[Length(max: 5000)]
    public string $url;
}
