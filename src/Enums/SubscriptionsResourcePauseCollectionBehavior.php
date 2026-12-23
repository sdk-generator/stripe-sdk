<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionsResourcePauseCollectionBehavior: string
{
    case KeepAsDraft = 'keep_as_draft';
    case MarkUncollectible = 'mark_uncollectible';
    case VoidModel = 'void';
}
