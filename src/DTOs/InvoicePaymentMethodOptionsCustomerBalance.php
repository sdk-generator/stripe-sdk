<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutCustomerBalancePaymentMethodOptionsFundingType;

final class InvoicePaymentMethodOptionsCustomerBalance extends DTO
{
    public InvoicePaymentMethodOptionsCustomerBalanceBankTransfer $bank_transfer;

    public ?CheckoutCustomerBalancePaymentMethodOptionsFundingType $funding_type;
}
