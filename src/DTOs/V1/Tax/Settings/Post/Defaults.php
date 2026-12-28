<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Settings\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductResourceTaxSettingsDefaultsTaxBehavior;

final class Defaults extends DTO
{
    public TaxProductResourceTaxSettingsDefaultsTaxBehavior $tax_behavior;

    public string $tax_code;
}
