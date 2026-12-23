<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\CustomerBalance\Option1;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes;
use \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\CustomerBalance\Option1\BankTransfer\EuBankTransfer;
use \StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\CustomerBalance\Option1\BankTransferType;

final class BankTransfer extends DTO
{
    public EuBankTransfer $eu_bank_transfer;

    public PostPaymentIntentsBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes $requested_address_types;

    #[Required]
    public BankTransferType $type;
}
