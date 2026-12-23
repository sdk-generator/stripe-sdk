<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\CustomerBalance;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyPaymentMethodOptionsCustomerBalanceBankTransferRequestedAddressTypes;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\CustomerBalance\BankTransfer\EuBankTransfer;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\CustomerBalance\BankTransferType;

final class BankTransfer extends DTO
{
    public EuBankTransfer $eu_bank_transfer;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCustomerBalanceBankTransferRequestedAddressTypes $requested_address_types;

    #[Required]
    public BankTransferType $type;
}
