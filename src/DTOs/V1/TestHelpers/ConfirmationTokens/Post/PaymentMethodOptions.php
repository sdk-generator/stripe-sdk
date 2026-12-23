<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodOptions\Card;

final class PaymentMethodOptions extends DTO
{
    public Card $card;
}
