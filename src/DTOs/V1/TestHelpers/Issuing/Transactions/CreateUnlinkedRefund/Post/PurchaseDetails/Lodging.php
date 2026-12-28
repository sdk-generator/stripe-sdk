<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post\PurchaseDetails;

use \SDKRuntime\Models\DTO;

final class Lodging extends DTO
{
    public int $check_in_at;

    public int $nights;
}
