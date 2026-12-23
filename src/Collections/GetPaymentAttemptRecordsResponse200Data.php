<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentAttemptRecord;
use \TypedArray\TypedCollection;

final class GetPaymentAttemptRecordsResponse200Data extends TypedCollection
{
    protected PaymentAttemptRecord $type;
}
