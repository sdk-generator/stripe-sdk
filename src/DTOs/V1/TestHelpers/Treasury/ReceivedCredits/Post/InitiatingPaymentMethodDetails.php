<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\ReceivedCredits\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\ReceivedCredits\Post\InitiatingPaymentMethodDetails\UsBankAccount;

final class InitiatingPaymentMethodDetails extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'us_bank_account';

    public UsBankAccount $us_bank_account;
}
