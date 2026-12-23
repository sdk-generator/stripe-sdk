<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTaxRegistrationsBodyCountryOptionsJp extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsJpStandard $standard;

    #[Wire('type')]
    public const string TYPE = 'standard';
}
