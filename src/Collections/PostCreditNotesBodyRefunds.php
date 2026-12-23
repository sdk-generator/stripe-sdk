<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCreditNotesBodyRefundsItem;
use \TypedArray\TypedCollection;

final class PostCreditNotesBodyRefunds extends TypedCollection
{
    protected PostCreditNotesBodyRefundsItem $type;
}
