<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post\Card;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentMethods\Post\Card\Option1\Networks;

final class Option1 extends DTO
{
    #[Length(max: 5000)]
    public string $cvc;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    public Networks $networks;

    #[Required, Length(max: 5000)]
    public string $number;
}
