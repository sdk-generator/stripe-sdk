<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1;

enum SettingsPaymentBehavior: string
{
    case ResumeOnPaymentAttempt = 'resume_on_payment_attempt';
    case ResumeOnPaymentSuccess = 'resume_on_payment_success';
}
