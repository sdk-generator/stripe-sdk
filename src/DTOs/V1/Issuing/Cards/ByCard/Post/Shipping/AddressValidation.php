<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post\Shipping;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Issuing\Cards\ByCard\Post\Shipping\AddressValidationMode;

final class AddressValidation extends DTO
{
    #[Required]
    public AddressValidationMode $mode;
}
