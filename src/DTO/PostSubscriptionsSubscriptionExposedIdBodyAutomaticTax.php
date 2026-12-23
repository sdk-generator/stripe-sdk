<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsSubscriptionExposedIdBodyAutomaticTax extends DTO
{
    #[Required]
    public bool $enabled;

    public PostSubscriptionsSubscriptionExposedIdBodyAutomaticTaxLiability $liability;
}
