<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodOptions\Card\Installments;

final class Card extends DTO
{
    public Installments $installments;
}
