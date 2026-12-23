<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\Post;

enum ConsentCollectionTermsOfService: string
{
    case None = 'none';
    case Required = 'required';
}
