<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\FundingInstructions\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomersCustomerFundingInstructionsBodyBankTransferRequestedAddressTypes;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\FundingInstructions\Post\BankTransfer\EuBankTransfer;
use \StripeSDK\Enums\V1\Customers\ByCustomer\FundingInstructions\Post\BankTransferType;

final class BankTransfer extends DTO
{
    public EuBankTransfer $eu_bank_transfer;

    public PostCustomersCustomerFundingInstructionsBodyBankTransferRequestedAddressTypes $requested_address_types;

    #[Required]
    public BankTransferType $type;
}
