<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypes;
use \StripeSDK\Enums\CheckoutCustomerBalanceBankTransferPaymentMethodOptionsType;

final class CheckoutCustomerBalanceBankTransferPaymentMethodOptions extends DTO
{
    public PaymentMethodOptionsCustomerBalanceEuBankAccount $eu_bank_transfer;

    public CheckoutCustomerBalanceBankTransferPaymentMethodOptionsRequestedAddressTypes $requested_address_types;

    public ?CheckoutCustomerBalanceBankTransferPaymentMethodOptionsType $type;
}
