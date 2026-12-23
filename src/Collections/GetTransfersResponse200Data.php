<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Transfer;
use \TypedArray\TypedCollection;

final class GetTransfersResponse200Data extends TypedCollection
{
    protected Transfer $type;
}
