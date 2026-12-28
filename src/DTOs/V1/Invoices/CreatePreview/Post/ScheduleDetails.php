<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\BillingMode;
use \StripeSDK\Enums\PortalSubscriptionCancelProrationBehavior;
use \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\ScheduleDetailsEndBehavior;

final class ScheduleDetails extends DTO
{
    public BillingMode $billing_mode;

    public ScheduleDetailsEndBehavior $end_behavior;

    public Phases $phases;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;
}
