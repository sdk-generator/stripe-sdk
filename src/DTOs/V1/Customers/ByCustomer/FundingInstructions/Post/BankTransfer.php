<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\FundingInstructions\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomersCustomerFundingInstructionsBodyBankTransferRequestedAddressTypes;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\FundingInstructions\Post\BankTransfer\EuBankTransfer;
use \StripeSDK\Enums\Type16;

final class BankTransfer extends DTO
{
    public EuBankTransfer $eu_bank_transfer;

    public PostCustomersCustomerFundingInstructionsBodyBankTransferRequestedAddressTypes $requested_address_types;

    #[Required]
    public Type16 $type;
}
