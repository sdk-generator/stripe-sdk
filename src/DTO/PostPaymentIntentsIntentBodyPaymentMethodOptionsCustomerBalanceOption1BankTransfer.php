<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes;
use \StripeSDK\Enums\Type16;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsCustomerBalanceOption1BankTransfer extends DTO
{
    public PostPaymentIntentsIntentBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferEuBankTransfer $eu_bank_transfer;

    public PostPaymentIntentsIntentBodyPaymentMethodOptionsCustomerBalanceOption1BankTransferRequestedAddressTypes $requested_address_types;

    #[Required]
    public Type16 $type;
}
