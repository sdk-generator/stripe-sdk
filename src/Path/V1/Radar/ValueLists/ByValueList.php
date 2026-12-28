<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Radar\ValueLists;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByValueList extends UriParams
{
    #[Length(max: 5000)]
    public string $value_list;
}
