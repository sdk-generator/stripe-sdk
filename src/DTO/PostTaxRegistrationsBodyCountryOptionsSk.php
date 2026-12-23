<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type80;

final class PostTaxRegistrationsBodyCountryOptionsSk extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsSkStandard $standard;

    #[Required]
    public Type80 $type;
}
