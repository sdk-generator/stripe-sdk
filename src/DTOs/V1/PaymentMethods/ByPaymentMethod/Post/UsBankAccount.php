<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType,
    InboundTransfersPaymentMethodDetailsUsBankAccountAccountType
};

final class UsBankAccount extends DTO
{
    public InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    public InboundTransfersPaymentMethodDetailsUsBankAccountAccountType $account_type;
}
