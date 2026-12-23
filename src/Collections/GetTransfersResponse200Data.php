<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Transfer;
use \TypedArray\TypedCollection;

final class GetTransfersResponse200Data extends TypedCollection
{
    protected Transfer $type;
}
