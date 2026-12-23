<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class PostAccountsAccountBankAccountsBodyBankAccountOption1DocumentsBankAccountOwnershipVerification extends DTO
{
    public Strings $files;
}
