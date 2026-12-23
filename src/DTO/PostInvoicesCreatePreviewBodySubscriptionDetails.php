<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedules,
    PostInvoicesCreatePreviewBodySubscriptionDetailsItems, StringMap
};
use \StripeSDK\Enums\{ProrationBehavior, ResumeAt};

final class PostInvoicesCreatePreviewBodySubscriptionDetails extends DTO
{
    public PostInvoicesCreatePreviewBodySubscriptionDetailsBillingCycleAnchor $billing_cycle_anchor;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsBillingMode $billing_mode;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedules|string $billing_schedules;

    public int|string $cancel_at;

    public bool $cancel_at_period_end;

    public bool $cancel_now;

    public StringMap|string $default_tax_rates;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsItems $items;

    public string|stdClass $metadata;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsPause $pause;

    public ProrationBehavior $proration_behavior;

    public int $proration_date;

    #[Length(max: 5000)]
    public ResumeAt $resume_at;

    public int $start_date;

    public string|int $trial_end;
}
