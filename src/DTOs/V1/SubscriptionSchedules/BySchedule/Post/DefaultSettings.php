<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\{AutomaticTax, InvoiceSettings};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\BillingThresholds\Option1;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\TransferData\Option1 as Option12;
use \StripeSDK\Enums\{BillingCycleAnchor2, CollectionMethod};

final class DefaultSettings extends DTO
{
    public float $application_fee_percent;

    public AutomaticTax $automatic_tax;

    public BillingCycleAnchor2 $billing_cycle_anchor;

    public string|Option1 $billing_thresholds;

    public CollectionMethod $collection_method;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public string $description;

    public InvoiceSettings $invoice_settings;

    public string $on_behalf_of;

    public string|Option12 $transfer_data;
}
