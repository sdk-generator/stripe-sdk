<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\InvoiceSettingCustomFieldArray;
use \StripeSDK\Collections\SubscriptionsResourceSubscriptionInvoiceSettings\AccountTaxIds;

final class SubscriptionsResourceSubscriptionInvoiceSettings extends DTO
{
    public ?AccountTaxIds $account_tax_ids;

    public ?InvoiceSettingCustomFieldArray $custom_fields;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $footer;

    #[Required]
    public ConnectAccountReference $issuer;
}
