<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes;
use \StripeSDK\Enums\Type16;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCustomerBalanceOption1BankTransfer extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferEuBankTransfer $eu_bank_transfer;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes $requested_address_types;

    #[Required]
    public Type16 $type;
}
