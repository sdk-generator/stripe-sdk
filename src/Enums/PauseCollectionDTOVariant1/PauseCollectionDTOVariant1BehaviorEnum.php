<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PauseCollectionDTOVariant1;

enum PauseCollectionDTOVariant1BehaviorEnum: string
{
    case KeepAsDraft = 'keep_as_draft';
    case MarkUncollectible = 'mark_uncollectible';
    case Void_ = 'void';
}
