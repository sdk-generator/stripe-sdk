<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTaxRegistrationsBodyCountryOptionsBh extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsBhStandard $standard;

    #[Wire('type')]
    public const string TYPE = 'standard';
}
