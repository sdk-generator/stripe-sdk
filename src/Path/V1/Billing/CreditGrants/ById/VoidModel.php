<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Billing\CreditGrants\ById;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class VoidModel extends UriParams
{
    #[Length(max: 5000)]
    public string $id;
}
