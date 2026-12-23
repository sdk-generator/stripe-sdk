<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentDetails\MoneyMovementDetails;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CustomerPresence, PaymentType};

final class Card extends DTO
{
    public CustomerPresence $customer_presence;

    public PaymentType $payment_type;
}
