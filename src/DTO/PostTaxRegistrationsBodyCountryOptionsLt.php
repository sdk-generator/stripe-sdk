<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type80;

final class PostTaxRegistrationsBodyCountryOptionsLt extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsLtStandard $standard;

    #[Required]
    public Type80 $type;
}
