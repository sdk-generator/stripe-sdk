<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\ReceivedCredits\Post\InitiatingPaymentMethodDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UsBankAccount extends DTO
{
    #[Length(max: 5000)]
    public string $account_holder_name;

    #[Length(max: 5000)]
    public string $account_number;

    #[Length(max: 5000)]
    public string $routing_number;
}
