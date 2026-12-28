<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentMethodOptionsCustomerBalanceBankTransfer\RequestedAddressTypes;
use \StripeSDK\Enums\CheckoutCustomerBalanceBankTransferPaymentMethodOptionsType;

final class PaymentMethodOptionsCustomerBalanceBankTransfer extends DTO
{
    public PaymentMethodOptionsCustomerBalanceEuBankAccount $eu_bank_transfer;

    public RequestedAddressTypes $requested_address_types;

    public ?CheckoutCustomerBalanceBankTransferPaymentMethodOptionsType $type;
}
