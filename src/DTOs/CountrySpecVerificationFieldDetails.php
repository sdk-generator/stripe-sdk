<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class CountrySpecVerificationFieldDetails extends DTO
{
    #[Required]
    public Strings $additional;

    #[Required]
    public Strings $minimum;
}
