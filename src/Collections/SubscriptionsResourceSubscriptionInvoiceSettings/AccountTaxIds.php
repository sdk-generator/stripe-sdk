<?php
declare(strict_types=1);

namespace StripeSDK\Collections\SubscriptionsResourceSubscriptionInvoiceSettings;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{DeletedTaxId, TaxId};
use \TypedArray\TypedCollection;

final class AccountTaxIds extends TypedCollection
{
    #[Discriminator('deleted', ['true' => DeletedTaxId::class], whenMissing: TaxId::class)]
    protected string|TaxId|DeletedTaxId $type;
}
