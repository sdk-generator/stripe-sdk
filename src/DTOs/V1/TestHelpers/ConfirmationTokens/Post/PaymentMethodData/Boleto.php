<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Boleto extends DTO
{
    #[Required, Length(max: 5000)]
    public string $tax_id;
}
