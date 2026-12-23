<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemInvoiceSettings extends DTO
{
    public StringMap|string $account_tax_ids;

    public int $days_until_due;

    public PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemInvoiceSettingsIssuer $issuer;
}
