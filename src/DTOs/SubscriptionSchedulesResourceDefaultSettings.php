<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{InvoiceCollectionMethod, SubscriptionSchedulePhaseConfigurationBillingCycleAnchor};

final class SubscriptionSchedulesResourceDefaultSettings extends DTO
{
    public ?float $application_fee_percent;

    public SubscriptionSchedulesResourceDefaultSettingsAutomaticTax $automatic_tax;

    #[Required]
    public SubscriptionSchedulePhaseConfigurationBillingCycleAnchor $billing_cycle_anchor;

    public ?SubscriptionBillingThresholds $billing_thresholds;

    public ?InvoiceCollectionMethod $collection_method;

    public string|PaymentMethod|null $default_payment_method;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public InvoiceSettingSubscriptionScheduleSetting $invoice_settings;

    public string|Account|null $on_behalf_of;

    public ?SubscriptionTransferData $transfer_data;
}
