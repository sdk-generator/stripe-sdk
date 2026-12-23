<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaOption1SubscriptionsListItemNextBilling extends DTO
{
    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $date;
}
