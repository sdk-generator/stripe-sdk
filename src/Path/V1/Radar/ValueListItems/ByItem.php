<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Radar\ValueListItems;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByItem extends UriParams
{
    #[Length(max: 5000)]
    public string $item;
}
