<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingDispute;
use \TypedArray\TypedCollection;

final class GetIssuingDisputesResponse200Data extends TypedCollection
{
    protected IssuingDispute $type;
}
