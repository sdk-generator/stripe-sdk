<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Tax\Registrations\Post\CountryOptions\Us\StateSalesTax\Elections;

final class StateSalesTax extends DTO
{
    #[Required]
    public Elections $elections;
}
