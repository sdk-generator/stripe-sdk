<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Identity\VerificationSessions\BySession;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Cancel extends UriParams
{
    #[Length(max: 5000)]
    public string $session;
}
