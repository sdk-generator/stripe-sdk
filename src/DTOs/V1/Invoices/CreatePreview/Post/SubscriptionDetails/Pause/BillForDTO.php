<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Pause;

/**
 * bill_for_param
 */
final class BillForDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Pause\BillFor\UsageThroughDTO $outstanding_usage_through;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Pause\BillFor\TimeFromDTO $unused_time_from;
}
