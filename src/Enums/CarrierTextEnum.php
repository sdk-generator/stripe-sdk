<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - issuing_personalization_design_rejection_reasons.Carrier_textItem
 * - V1.TestHelpers.Issuing.PersonalizationDesigns.ByPersonalizationDesign.Reject.Post.Rejection_reasons.Carrier_textItem
 */
enum CarrierTextEnum: string
{
    case GeographicLocation = 'geographic_location';
    case Inappropriate = 'inappropriate';
    case NetworkName = 'network_name';
    case NonFiatCurrency = 'non_fiat_currency';
    case Other = 'other';
    case OtherEntity = 'other_entity';
    case PromotionalMaterial = 'promotional_material';
}
