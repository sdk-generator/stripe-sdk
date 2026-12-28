<?php
declare(strict_types=1);

namespace StripeSDK\Collections\BillingPortal;

use \StripeSDK\DTOs\BillingPortal\Configuration;
use \TypedArray\TypedCollection;

final class ConfigurationArray extends TypedCollection
{
    protected Configuration $type;
}
