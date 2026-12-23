<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentLinksResourceConsentCollectionTermsOfService: string
{
    case None = 'none';
    case Required = 'required';
}
