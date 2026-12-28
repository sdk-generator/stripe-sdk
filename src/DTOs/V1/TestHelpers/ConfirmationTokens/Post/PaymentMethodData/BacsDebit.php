<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class BacsDebit extends DTO
{
    #[Length(max: 5000)]
    public string $account_number;

    #[Length(max: 5000)]
    public string $sort_code;
}
