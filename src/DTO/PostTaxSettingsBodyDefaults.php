<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxBehavior3;

final class PostTaxSettingsBodyDefaults extends DTO
{
    public TaxBehavior3 $tax_behavior;

    public string $tax_code;
}
