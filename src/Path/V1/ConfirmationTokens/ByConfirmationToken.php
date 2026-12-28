<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\ConfirmationTokens;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByConfirmationToken extends UriParams
{
    #[Length(max: 5000)]
    public string $confirmation_token;
}
