<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsLodging extends DTO
{
    public int $check_in_at;

    public int $nights;
}
