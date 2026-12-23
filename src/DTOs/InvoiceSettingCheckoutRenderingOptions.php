<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class InvoiceSettingCheckoutRenderingOptions extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $amount_tax_display;

    #[Length(max: 5000), NullableField]
    public ?string $template;
}
