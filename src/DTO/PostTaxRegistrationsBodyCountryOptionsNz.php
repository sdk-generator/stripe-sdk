<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTaxRegistrationsBodyCountryOptionsNz extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsNzStandard $standard;

    #[Wire('type')]
    public const string TYPE = 'standard';
}
