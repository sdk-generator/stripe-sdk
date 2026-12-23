<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostCustomersCustomerSourcesBody extends DTO
{
    #[Length(max: 5000)]
    public string $alipay_account;

    public string|PostCustomersCustomerSourcesBodyBankAccountOption1 $bank_account;

    public string|PostCustomersCustomerSourcesBodyCardOption1 $card;

    public StringMap $expand;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $source;
}
