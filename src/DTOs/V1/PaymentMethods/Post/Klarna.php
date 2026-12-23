<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentMethods\Post\Klarna\Dob;

final class Klarna extends DTO
{
    public Dob $dob;
}
