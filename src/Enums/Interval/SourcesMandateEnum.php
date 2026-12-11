<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Interval;

/**
 * Used by:
 * - V1.Sources.Post.Mandate.Interval
 * - V1.Sources.BySource.Post.Mandate.Interval
 */
enum SourcesMandateEnum: string
{
    case OneTime = 'one_time';
    case Scheduled = 'scheduled';
    case Variable = 'variable';
}
