<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionConsentCollectionTermsOfService: string
{
    case None = 'none';
    case Required = 'required';
}
