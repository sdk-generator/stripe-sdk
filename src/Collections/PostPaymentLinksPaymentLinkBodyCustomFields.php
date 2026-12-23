<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPaymentLinksPaymentLinkBodyCustomFieldsItem;
use \TypedArray\TypedCollection;

final class PostPaymentLinksPaymentLinkBodyCustomFields extends TypedCollection
{
    protected PostPaymentLinksPaymentLinkBodyCustomFieldsItem $type;
}
