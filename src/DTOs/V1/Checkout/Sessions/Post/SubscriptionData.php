<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\{
    BillingCycleAnchorConfig, BillingMode, InvoiceSettings, PendingInvoiceItemInterval, TransferData, TrialSettings
};
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\SubscriptionDataProrationBehavior;

final class SubscriptionData extends DTO
{
    public float $application_fee_percent;

    public int $billing_cycle_anchor;

    public BillingCycleAnchorConfig $billing_cycle_anchor_config;

    public BillingMode $billing_mode;

    public StringMap $default_tax_rates;

    #[Length(max: 500)]
    public string $description;

    public InvoiceSettings $invoice_settings;

    public StringMap $metadata;

    public string $on_behalf_of;

    public PendingInvoiceItemInterval $pending_invoice_item_interval;

    public SubscriptionDataProrationBehavior $proration_behavior;

    public TransferData $transfer_data;

    public int $trial_end;

    public int $trial_period_days;

    public TrialSettings $trial_settings;
}
