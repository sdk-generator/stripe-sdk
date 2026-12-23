<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodOptions\Card\Installments;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Interval3, Type54};

final class Plan extends DTO
{
    public int $count;

    public Interval3 $interval;

    #[Required]
    public Type54 $type;
}
