<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type18;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAutomaticTaxLiability extends DTO
{
    public string $account;

    #[Required]
    public Type18 $type;
}
