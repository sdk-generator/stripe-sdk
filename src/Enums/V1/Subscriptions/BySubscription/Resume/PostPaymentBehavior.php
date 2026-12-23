<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\BySubscription\Resume;

enum PostPaymentBehavior: string
{
    case ResumeOnPaymentAttempt = 'resume_on_payment_attempt';
    case ResumeOnPaymentSuccess = 'resume_on_payment_success';
}
