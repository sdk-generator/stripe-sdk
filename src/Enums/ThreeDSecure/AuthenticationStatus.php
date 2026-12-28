<?php
declare(strict_types=1);

namespace StripeSDK\Enums\ThreeDSecure;

enum AuthenticationStatus: string
{
    case Canceled = 'canceled';
    case Error = 'error';
    case Failed = 'failed';
    case RequiresChallenge = 'requires_challenge';
    case RequiresSubmission = 'requires_submission';
    case Succeeded = 'succeeded';
}
