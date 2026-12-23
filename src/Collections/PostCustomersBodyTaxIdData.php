<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCustomersBodyTaxIdDataItem;
use \TypedArray\TypedCollection;

final class PostCustomersBodyTaxIdData extends TypedCollection
{
    protected PostCustomersBodyTaxIdDataItem $type;
}
