<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FutureUsage\{Installment, Recurring};
use \StripeSDK\Enums\Type92;

final class FutureUsage extends DTO
{
    public Installment $installment;

    public Recurring $recurring;

    #[Required]
    public Type92 $type;
}
