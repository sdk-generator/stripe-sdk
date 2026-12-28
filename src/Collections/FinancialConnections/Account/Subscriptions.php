<?php
declare(strict_types=1);

namespace StripeSDK\Collections\FinancialConnections\Account;

use \StripeSDK\Enums\AccountSubscriptions;
use \TypedArray\TypedCollection;

final class Subscriptions extends TypedCollection
{
    protected AccountSubscriptions $type;
}
