<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostBillingMeterEventAdjustmentsBodyCancel extends DTO
{
    #[Length(max: 100)]
    public string $identifier;
}
