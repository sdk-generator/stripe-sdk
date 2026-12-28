<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\Post\BankAccount\Option1;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\Post\Card\Option1 as CardOption1;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $alipay_account;

    public string|Option1 $bank_account;

    public string|CardOption1 $card;

    public StringMap $expand;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $source;
}
