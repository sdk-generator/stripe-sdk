<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\FileLink;
use \TypedArray\TypedCollection;

final class FileLinksData extends TypedCollection
{
    protected FileLink $type;
}
