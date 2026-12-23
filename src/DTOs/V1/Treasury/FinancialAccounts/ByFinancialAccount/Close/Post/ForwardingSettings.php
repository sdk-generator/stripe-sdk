<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Close\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Treasury\FinancialAccounts\ByFinancialAccount\Close\Post\ForwardingSettingsType;

final class ForwardingSettings extends DTO
{
    public string $financial_account;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Required]
    public ForwardingSettingsType $type;
}
