<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InsightsResourcesPaymentEvaluationUserInterventionResolvedOutcome: string
{
    case Abandoned = 'abandoned';
    case Failed = 'failed';
    case Passed = 'passed';
}
