<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CountrySpecVerificationFields extends DTO
{
    #[Required]
    public CountrySpecVerificationFieldDetails $company;

    #[Required]
    public CountrySpecVerificationFieldDetails $individual;
}
