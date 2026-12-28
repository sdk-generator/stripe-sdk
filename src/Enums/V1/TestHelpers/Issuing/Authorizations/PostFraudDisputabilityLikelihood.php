<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations;

enum PostFraudDisputabilityLikelihood: string
{
    case Neutral = 'neutral';
    case Unknown = 'unknown';
    case VeryLikely = 'very_likely';
    case VeryUnlikely = 'very_unlikely';
}
