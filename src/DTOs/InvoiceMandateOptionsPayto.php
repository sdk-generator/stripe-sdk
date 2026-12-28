<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{InvoiceMandateOptionsCardAmountType, InvoiceMandateOptionsPaytoPurpose};

final class InvoiceMandateOptionsPayto extends DTO
{
    public ?int $amount;

    public ?InvoiceMandateOptionsCardAmountType $amount_type;

    public ?InvoiceMandateOptionsPaytoPurpose $purpose;
}
