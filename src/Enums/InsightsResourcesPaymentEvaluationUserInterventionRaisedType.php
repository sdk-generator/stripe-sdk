<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InsightsResourcesPaymentEvaluationUserInterventionRaisedType: string
{
    case N3ds = '3ds';
    case Captcha = 'captcha';
    case Custom = 'custom';
}
