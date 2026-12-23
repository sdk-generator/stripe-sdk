<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethods\Post\IdealBank;

final class Ideal extends DTO
{
    #[Length(max: 5000)]
    public IdealBank $bank;
}
