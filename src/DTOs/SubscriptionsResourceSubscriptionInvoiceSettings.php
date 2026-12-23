<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    SubscriptionsResourceSubscriptionInvoiceSettingsAccountTaxIds,
    SubscriptionsResourceSubscriptionInvoiceSettingsCustomFields
};

final class SubscriptionsResourceSubscriptionInvoiceSettings extends DTO
{
    public ?SubscriptionsResourceSubscriptionInvoiceSettingsAccountTaxIds $account_tax_ids;

    public ?SubscriptionsResourceSubscriptionInvoiceSettingsCustomFields $custom_fields;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $footer;

    #[Required]
    public ConnectAccountReference $issuer;
}
