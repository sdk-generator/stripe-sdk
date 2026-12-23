<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Dispute;
use \TypedArray\TypedCollection;

final class GetDisputesResponse200Data extends TypedCollection
{
    protected Dispute $type;
}
