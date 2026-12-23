<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsReceipt;

final class PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetails extends DTO
{
    public PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsFleet $fleet;

    public PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsFlight $flight;

    public PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsFuel $fuel;

    public PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsLodging $lodging;

    public PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsReceipt $receipt;

    #[Length(max: 5000)]
    public string $reference;
}
