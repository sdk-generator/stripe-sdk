<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PaymentRecord;
use \TypedArray\TypedCollection;

final class GetPaymentRecordsResponse200Data extends TypedCollection
{
    protected PaymentRecord $type;
}
