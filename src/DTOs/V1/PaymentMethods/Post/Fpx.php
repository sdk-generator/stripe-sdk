<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethods\Post\FpxBank;

final class Fpx extends DTO
{
    #[Required, Length(max: 5000)]
    public FpxBank $bank;
}
