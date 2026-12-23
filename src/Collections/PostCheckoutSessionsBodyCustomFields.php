<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCheckoutSessionsBodyCustomFieldsItem;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyCustomFields extends TypedCollection
{
    protected PostCheckoutSessionsBodyCustomFieldsItem $type;
}
