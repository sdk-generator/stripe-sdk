<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post;

enum ConsentCollectionTermsOfService: string
{
    case None = 'none';
    case Required = 'required';
}
