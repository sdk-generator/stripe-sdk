<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTaxRegistrationsBodyCountryOptionsCm extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'simplified';
}
