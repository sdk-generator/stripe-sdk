<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The mandate includes the type of customer acceptance information, such as: `online` or `offline`.
 *
 * Used by:
 * - customer_acceptance.Type
 * - terminal.reader.Status
 * - V1.PaymentIntents.Post.Mandate_data.Customer_acceptance.Type
 * - MandateDataDTOVariant1.Customer_acceptance.Type
 * - V1.SetupIntents.Post.Mandate_data.Customer_acceptance.Type
 * - MandateDataDTO2Variant1.Customer_acceptance.Type
 * - V1.Sources.Post.Mandate.Acceptance.Type
 * - V1.Sources.BySource.Post.Mandate.Acceptance.Type
 * - V1.Terminal.Readers.Get.Query.Status
 */
enum CustomerAcceptanceEnum: string
{
    case Offline = 'offline';
    case Online = 'online';
}
