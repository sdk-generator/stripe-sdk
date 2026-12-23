<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTaxRegistrationsBodyCountryOptionsMr extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsMrStandard $standard;

    #[Wire('type')]
    public const string TYPE = 'standard';
}
