<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentEvaluationRecommendedAction: string
{
    case Block = 'block';
    case ContinueModel = 'continue';
}
