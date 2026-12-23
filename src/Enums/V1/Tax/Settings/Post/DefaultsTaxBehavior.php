<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Tax\Settings\Post;

enum DefaultsTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case InferredByCurrency = 'inferred_by_currency';
}
