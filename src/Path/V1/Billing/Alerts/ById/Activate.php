<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Billing\Alerts\ById;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Activate extends UriParams
{
    #[Length(max: 5000)]
    public string $id;
}
