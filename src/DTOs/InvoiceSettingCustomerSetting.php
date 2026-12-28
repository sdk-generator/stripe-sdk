<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\InvoiceSettingCustomFieldArray;

final class InvoiceSettingCustomerSetting extends DTO
{
    public ?InvoiceSettingCustomFieldArray $custom_fields;

    public string|PaymentMethod|null $default_payment_method;

    #[Length(max: 5000), NullableField]
    public ?string $footer;

    public ?InvoiceSettingCustomerRenderingOptions $rendering_options;
}
