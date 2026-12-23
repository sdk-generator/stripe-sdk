<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{InvoiceMandateOptionsPaytoAmountType, InvoiceMandateOptionsPaytoPurpose};

final class InvoiceMandateOptionsPayto extends DTO
{
    public ?int $amount;

    public ?InvoiceMandateOptionsPaytoAmountType $amount_type;

    public ?InvoiceMandateOptionsPaytoPurpose $purpose;
}
