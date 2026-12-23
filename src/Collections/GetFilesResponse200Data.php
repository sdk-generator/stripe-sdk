<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\File;
use \TypedArray\TypedCollection;

final class GetFilesResponse200Data extends TypedCollection
{
    protected File $type;
}
