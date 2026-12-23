<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTaxRegistrationsBodyCountryOptionsRs extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsRsStandard $standard;

    #[Wire('type')]
    public const string TYPE = 'standard';
}
