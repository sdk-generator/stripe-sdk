<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentDetails\MoneyMovementDetails;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Radar\PaymentEvaluations\Post\PaymentDetails\MoneyMovementDetails\{
    CardCustomerPresence, CardPaymentType
};

final class Card extends DTO
{
    public CardCustomerPresence $customer_presence;

    public CardPaymentType $payment_type;
}
