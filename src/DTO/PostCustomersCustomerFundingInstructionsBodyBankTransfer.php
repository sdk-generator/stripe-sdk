<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomersCustomerFundingInstructionsBodyBankTransferRequestedAddressTypes;
use \StripeSDK\Enums\Type16;

final class PostCustomersCustomerFundingInstructionsBodyBankTransfer extends DTO
{
    public PostCustomersCustomerFundingInstructionsBodyBankTransferEuBankTransfer $eu_bank_transfer;

    public PostCustomersCustomerFundingInstructionsBodyBankTransferRequestedAddressTypes $requested_address_types;

    #[Required]
    public Type16 $type;
}
