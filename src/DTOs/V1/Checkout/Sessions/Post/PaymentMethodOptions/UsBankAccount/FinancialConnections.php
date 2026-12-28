<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Checkout\Sessions\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections\{
    Permissions, Prefetch
};

final class FinancialConnections extends DTO
{
    public Permissions $permissions;

    public Prefetch $prefetch;
}
