<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{BillingCycleAnchor2, CollectionMethod};

final class PostSubscriptionSchedulesScheduleBodyDefaultSettings extends DTO
{
    public float $application_fee_percent;

    public PostSubscriptionSchedulesScheduleBodyDefaultSettingsAutomaticTax $automatic_tax;

    public BillingCycleAnchor2 $billing_cycle_anchor;

    public string|PostSubscriptionSchedulesScheduleBodyDefaultSettingsBillingThresholdsOption1 $billing_thresholds;

    public CollectionMethod $collection_method;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public string $description;

    public PostSubscriptionSchedulesScheduleBodyDefaultSettingsInvoiceSettings $invoice_settings;

    public string $on_behalf_of;

    public string|PostSubscriptionSchedulesScheduleBodyDefaultSettingsTransferDataOption1 $transfer_data;
}
