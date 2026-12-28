<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\SetupIntents\ByIntent;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class VerifyMicrodeposits extends UriParams
{
    #[Length(max: 5000)]
    public string $intent;
}
