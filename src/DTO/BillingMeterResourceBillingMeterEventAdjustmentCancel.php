<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class BillingMeterResourceBillingMeterEventAdjustmentCancel extends DTO
{
    #[Length(max: 100), NullableField]
    public ?string $identifier;
}
