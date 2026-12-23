<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\DTOs\{DeletedTaxId, TaxId};
use \TypedArray\TypedCollection;

final class SubscriptionsResourceSubscriptionInvoiceSettingsAccountTaxIds extends TypedCollection
{
    #[Discriminator('deleted', ['true' => DeletedTaxId::class], whenMissing: TaxId::class)]
    protected string|TaxId|DeletedTaxId $type;
}
