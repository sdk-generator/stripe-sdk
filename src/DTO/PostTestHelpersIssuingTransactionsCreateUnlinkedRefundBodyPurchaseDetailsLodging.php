<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsLodging extends DTO
{
    public int $check_in_at;

    public int $nights;
}
