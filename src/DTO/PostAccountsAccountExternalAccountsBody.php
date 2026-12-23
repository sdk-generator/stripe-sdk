<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostAccountsAccountExternalAccountsBody extends DTO
{
    public string|PostAccountsAccountExternalAccountsBodyBankAccountOption1 $bank_account;

    public bool $default_for_currency;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $external_account;

    public StringMap $metadata;
}
