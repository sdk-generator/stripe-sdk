<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentMethodOptionsCustomerBalanceBankTransferRequestedAddressTypes;
use \StripeSDK\Enums\Type16;

final class PaymentMethodOptionsCustomerBalanceBankTransfer extends DTO
{
    public PaymentMethodOptionsCustomerBalanceEuBankAccount $eu_bank_transfer;

    public PaymentMethodOptionsCustomerBalanceBankTransferRequestedAddressTypes $requested_address_types;

    public ?Type16 $type;
}
