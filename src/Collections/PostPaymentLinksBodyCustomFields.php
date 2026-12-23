<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPaymentLinksBodyCustomFieldsItem;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyCustomFields extends TypedCollection
{
    protected PostPaymentLinksBodyCustomFieldsItem $type;
}
