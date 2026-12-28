<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\BankAccounts\Post\BankAccount\Option1\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class BankAccountOwnershipVerification extends DTO
{
    public Strings $files;
}
