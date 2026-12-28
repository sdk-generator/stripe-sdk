<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\FinancialConnections\Sessions\Post;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPermissions;
use \TypedArray\TypedMap;

final class Permissions extends TypedMap
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPermissions $type;
}
