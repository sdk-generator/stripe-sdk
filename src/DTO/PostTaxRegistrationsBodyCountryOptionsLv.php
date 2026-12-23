<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type80;

final class PostTaxRegistrationsBodyCountryOptionsLv extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsLvStandard $standard;

    #[Required]
    public Type80 $type;
}
