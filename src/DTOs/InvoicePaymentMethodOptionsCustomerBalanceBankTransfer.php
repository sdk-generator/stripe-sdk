<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InvoicePaymentMethodOptionsCustomerBalanceBankTransfer extends DTO
{
    public InvoicePaymentMethodOptionsCustomerBalanceBankTransferEuBankTransfer $eu_bank_transfer;

    public ?string $type;
}
