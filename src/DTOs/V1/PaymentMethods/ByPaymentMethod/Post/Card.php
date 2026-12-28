<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\Card\Networks;

final class Card extends DTO
{
    public int $exp_month;

    public int $exp_year;

    public Networks $networks;
}
