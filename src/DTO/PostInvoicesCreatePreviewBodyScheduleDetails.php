<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesCreatePreviewBodyScheduleDetailsPhases;
use \StripeSDK\Enums\{EndBehavior2, ProrationBehavior};

final class PostInvoicesCreatePreviewBodyScheduleDetails extends DTO
{
    public PostInvoicesCreatePreviewBodyScheduleDetailsBillingMode $billing_mode;

    public EndBehavior2 $end_behavior;

    public PostInvoicesCreatePreviewBodyScheduleDetailsPhases $phases;

    public ProrationBehavior $proration_behavior;
}
