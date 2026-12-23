<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTestHelpersTreasuryReceivedDebitsBodyInitiatingPaymentMethodDetails extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'us_bank_account';

    public PostTestHelpersTreasuryReceivedDebitsBodyInitiatingPaymentMethodDetailsUsBankAccount $us_bank_account;
}
