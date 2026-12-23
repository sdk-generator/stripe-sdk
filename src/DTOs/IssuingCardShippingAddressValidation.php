<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Mode3, Result2};

final class IssuingCardShippingAddressValidation extends DTO
{
    #[Required]
    public Mode3 $mode;

    public ?Address $normalized_address;

    public ?Result2 $result;
}
