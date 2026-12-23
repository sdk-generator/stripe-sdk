<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CollectionMethod3;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1MandateOptions extends DTO
{
    public CollectionMethod3 $collection_method;
}
