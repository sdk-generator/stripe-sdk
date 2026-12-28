<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\{
    AddInvoiceItems, Discounts, Items
};
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\{
    AutomaticTax, Duration, InvoiceSettings, TransferData
};
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\BillingThresholds\Option1;
use \StripeSDK\Enums\{
    InvoiceCollectionMethod, PortalSubscriptionCancelProrationBehavior,
    SubscriptionSchedulePhaseConfigurationBillingCycleAnchor
};

final class Item extends DTO
{
    public AddInvoiceItems $add_invoice_items;

    public float $application_fee_percent;

    public AutomaticTax $automatic_tax;

    public SubscriptionSchedulePhaseConfigurationBillingCycleAnchor $billing_cycle_anchor;

    public string|Option1 $billing_thresholds;

    public InvoiceCollectionMethod $collection_method;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public StringMap|string $default_tax_rates;

    public string $description;

    public Discounts|string $discounts;

    public Duration $duration;

    public int|string $end_date;

    public InvoiceSettings $invoice_settings;

    #[Required]
    public Items $items;

    public StringMap $metadata;

    public string $on_behalf_of;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;

    public int|string $start_date;

    public TransferData $transfer_data;

    public bool $trial;

    public int|string $trial_end;
}
