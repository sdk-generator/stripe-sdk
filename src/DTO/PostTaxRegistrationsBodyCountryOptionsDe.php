<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type78;

final class PostTaxRegistrationsBodyCountryOptionsDe extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsDeStandard $standard;

    #[Required]
    public Type78 $type;
}
