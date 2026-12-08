<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PauseCollectionDTO2Variant1;

enum PauseCollectionDTO2Variant1BehaviorEnum: string
{
    case KeepAsDraft = 'keep_as_draft';
    case MarkUncollectible = 'mark_uncollectible';
    case Void_ = 'void';
}
