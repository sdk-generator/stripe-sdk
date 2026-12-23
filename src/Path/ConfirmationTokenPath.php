<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class ConfirmationTokenPath extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $confirmation_token;
}
