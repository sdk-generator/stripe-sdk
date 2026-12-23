<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Post\BankAccount\Option1;

final class Post extends DTO
{
    public string|Option1 $bank_account;

    public bool $default_for_currency;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $external_account;

    public StringMap $metadata;
}
