<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCreditNotesBodyLinesItem;
use \TypedArray\TypedCollection;

final class PostCreditNotesBodyLines extends TypedCollection
{
    protected PostCreditNotesBodyLinesItem $type;
}
