<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Mode3;

final class PostIssuingCardsBodyShippingAddressValidation extends DTO
{
    #[Required]
    public Mode3 $mode;
}
