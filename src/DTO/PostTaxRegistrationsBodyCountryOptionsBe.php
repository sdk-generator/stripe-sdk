<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type80;

final class PostTaxRegistrationsBodyCountryOptionsBe extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsBeStandard $standard;

    #[Required]
    public Type80 $type;
}
