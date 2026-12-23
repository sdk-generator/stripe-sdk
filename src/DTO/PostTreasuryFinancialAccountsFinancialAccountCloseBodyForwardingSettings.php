<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type113;

final class PostTreasuryFinancialAccountsFinancialAccountCloseBodyForwardingSettings extends DTO
{
    public string $financial_account;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Required]
    public Type113 $type;
}
