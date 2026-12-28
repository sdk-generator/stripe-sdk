<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\InvoiceSettingCustomFieldArray;

final class InvoiceSettingQuoteSetting extends DTO
{
    public ?InvoiceSettingCustomFieldArray $custom_fields;

    public ?int $days_until_due;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $footer;

    #[Required]
    public ConnectAccountReference $issuer;
}
