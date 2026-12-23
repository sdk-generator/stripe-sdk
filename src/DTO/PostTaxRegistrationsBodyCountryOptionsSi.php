<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type78;

final class PostTaxRegistrationsBodyCountryOptionsSi extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsSiStandard $standard;

    #[Required]
    public Type78 $type;
}
