<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{InvoiceSettingCustomFieldArray, StringMap};
use \StripeSDK\Collections\PaymentLinksResourceInvoiceSettings\AccountTaxIds;

final class PaymentLinksResourceInvoiceSettings extends DTO
{
    public ?AccountTaxIds $account_tax_ids;

    public ?InvoiceSettingCustomFieldArray $custom_fields;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $footer;

    public ?ConnectAccountReference $issuer;

    public ?StringMap $metadata;

    public ?InvoiceSettingCheckoutRenderingOptions $rendering_options;
}
