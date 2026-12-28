<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{IssuingCardShippingAddressValidationMode, IssuingCardShippingAddressValidationResult};

final class IssuingCardShippingAddressValidation extends DTO
{
    #[Required]
    public IssuingCardShippingAddressValidationMode $mode;

    public ?Address $normalized_address;

    public ?IssuingCardShippingAddressValidationResult $result;
}
