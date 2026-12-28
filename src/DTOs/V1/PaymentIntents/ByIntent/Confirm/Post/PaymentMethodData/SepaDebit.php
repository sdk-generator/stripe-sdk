<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SepaDebit extends DTO
{
    #[Required, Length(max: 5000)]
    public string $iban;
}
