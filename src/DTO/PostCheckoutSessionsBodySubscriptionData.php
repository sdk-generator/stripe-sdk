<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\ProrationBehavior2;

final class PostCheckoutSessionsBodySubscriptionData extends DTO
{
    public float $application_fee_percent;

    public int $billing_cycle_anchor;

    public PostCheckoutSessionsBodySubscriptionDataBillingCycleAnchorConfig $billing_cycle_anchor_config;

    public PostCheckoutSessionsBodySubscriptionDataBillingMode $billing_mode;

    public StringMap $default_tax_rates;

    #[Length(max: 500)]
    public string $description;

    public PostCheckoutSessionsBodySubscriptionDataInvoiceSettings $invoice_settings;

    public StringMap $metadata;

    public string $on_behalf_of;

    public PostCheckoutSessionsBodySubscriptionDataPendingInvoiceItemInterval $pending_invoice_item_interval;

    public ProrationBehavior2 $proration_behavior;

    public PostCheckoutSessionsBodySubscriptionDataTransferData $transfer_data;

    public int $trial_end;

    public int $trial_period_days;

    public PostCheckoutSessionsBodySubscriptionDataTrialSettings $trial_settings;
}
