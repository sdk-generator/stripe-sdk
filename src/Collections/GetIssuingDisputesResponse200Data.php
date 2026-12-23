<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Issuing\Dispute;
use \TypedArray\TypedCollection;

final class GetIssuingDisputesResponse200Data extends TypedCollection
{
    protected Dispute $type;
}
