<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTaxRegistrationsBodyCountryOptionsAw extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsAwStandard $standard;

    #[Wire('type')]
    public const string TYPE = 'standard';
}
