<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentMethodsBodyBoleto extends DTO
{
    #[Required, Length(max: 5000)]
    public string $tax_id;
}
