<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class NzBankAccount extends DTO
{
    #[Length(max: 5000)]
    public string $account_holder_name;

    #[Required, Length(max: 5000)]
    public string $account_number;

    #[Required, Length(max: 5000)]
    public string $bank_code;

    #[Required, Length(max: 5000)]
    public string $branch_code;

    #[Length(max: 128)]
    public string $reference;

    #[Required, Length(max: 5000)]
    public string $suffix;
}
