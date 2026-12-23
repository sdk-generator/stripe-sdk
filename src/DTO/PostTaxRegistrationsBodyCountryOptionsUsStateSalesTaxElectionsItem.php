<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type80;

final class PostTaxRegistrationsBodyCountryOptionsUsStateSalesTaxElectionsItem extends DTO
{
    #[Length(max: 5000)]
    public string $jurisdiction;

    #[Required]
    public Type80 $type;
}
