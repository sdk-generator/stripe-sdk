<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class PostAccountsAccountExternalAccountsBodyBankAccountOption1DocumentsBankAccountOwnershipVerification extends DTO
{
    public Strings $files;
}
