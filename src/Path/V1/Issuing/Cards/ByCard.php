<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Issuing\Cards;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByCard extends UriParams
{
    #[Length(max: 5000)]
    public string $card;
}
