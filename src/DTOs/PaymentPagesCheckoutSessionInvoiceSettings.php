<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PaymentPagesCheckoutSessionInvoiceSettingsAccountTaxIds, PaymentPagesCheckoutSessionInvoiceSettingsCustomFields,
    StringMap
};

final class PaymentPagesCheckoutSessionInvoiceSettings extends DTO
{
    public ?PaymentPagesCheckoutSessionInvoiceSettingsAccountTaxIds $account_tax_ids;

    public ?PaymentPagesCheckoutSessionInvoiceSettingsCustomFields $custom_fields;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $footer;

    public ?ConnectAccountReference $issuer;

    public ?StringMap $metadata;

    public ?InvoiceSettingCheckoutRenderingOptions $rendering_options;
}
