<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyPaymentMethodOptionsCustomerBalanceBankTransferRequestedAddressTypes;
use \StripeSDK\Enums\Type16;

final class PostCheckoutSessionsBodyPaymentMethodOptionsCustomerBalanceBankTransfer extends DTO
{
    public PostCheckoutSessionsBodyPaymentMethodOptionsCustomerBalanceBankTransferEuBankTransfer $eu_bank_transfer;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCustomerBalanceBankTransferRequestedAddressTypes $requested_address_types;

    #[Required]
    public Type16 $type;
}
