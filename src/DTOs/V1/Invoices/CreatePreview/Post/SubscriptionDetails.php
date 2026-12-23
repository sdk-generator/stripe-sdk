<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedules,
    PostInvoicesCreatePreviewBodySubscriptionDetailsItems, StringMap
};
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\{BillingCycleAnchor, BillingMode, Pause};
use \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\{SubscriptionDetailsProrationBehavior, SubscriptionDetailsResumeAt};

final class SubscriptionDetails extends DTO
{
    public BillingCycleAnchor $billing_cycle_anchor;

    public BillingMode $billing_mode;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedules|string $billing_schedules;

    public int|string $cancel_at;

    public bool $cancel_at_period_end;

    public bool $cancel_now;

    public StringMap|string $default_tax_rates;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsItems $items;

    public string|stdClass $metadata;

    public Pause $pause;

    public SubscriptionDetailsProrationBehavior $proration_behavior;

    public int $proration_date;

    #[Length(max: 5000)]
    public SubscriptionDetailsResumeAt $resume_at;

    public int $start_date;

    public string|int $trial_end;
}
