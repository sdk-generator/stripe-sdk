<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\FileLink;
use \TypedArray\TypedCollection;

final class GetFileLinksResponse200Data extends TypedCollection
{
    protected FileLink $type;
}
