<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesCreatePreviewBodyScheduleDetailsPhases;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\BillingMode;
use \StripeSDK\Enums\{EndBehavior2, ProrationBehavior};

final class ScheduleDetails extends DTO
{
    public BillingMode $billing_mode;

    public EndBehavior2 $end_behavior;

    public PostInvoicesCreatePreviewBodyScheduleDetailsPhases $phases;

    public ProrationBehavior $proration_behavior;
}
