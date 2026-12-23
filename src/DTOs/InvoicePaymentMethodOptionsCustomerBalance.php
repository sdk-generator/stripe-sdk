<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\FundingType;

final class InvoicePaymentMethodOptionsCustomerBalance extends DTO
{
    public InvoicePaymentMethodOptionsCustomerBalanceBankTransfer $bank_transfer;

    public ?FundingType $funding_type;
}
