<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Dispute;
use \TypedArray\TypedCollection;

final class GetDisputesResponse200Data extends TypedCollection
{
    protected Dispute $type;
}
