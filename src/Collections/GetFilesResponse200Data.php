<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\File;
use \TypedArray\TypedCollection;

final class GetFilesResponse200Data extends TypedCollection
{
    protected File $type;
}
