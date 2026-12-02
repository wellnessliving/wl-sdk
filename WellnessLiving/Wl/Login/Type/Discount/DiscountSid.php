<?php

namespace WellnessLiving\Wl\Login\Type\Discount;

/**
 * Categories of purchases for which may be applied discounts via client/member types.
 *
 * Last used ID: 10.
 */
class DiscountSid
{
  /**
   * Appointment Purchase Options.
   */
  const APPOINTMENT = 1;

  /**
   * Class/Event Purchase Options.
   */
  const CLASSES = 2;

  /**
   * One visit of class.
   */
  const ONE_CLASS = 6;

  /**
   * One visit of event.
   */
  const ONE_EVENT = 7;

  /**
   * One bookable asset.
   */
  const ONE_RESOURCE = 10;

  /**
   * One appointment of service.
   */
  const ONE_SERVICE = 8;

  /**
   * Packages.
   */
  const PACKAGE = 3;

  /**
   * Products.
   */
  const PRODUCT = 4;

  /**
   * Asset Purchase Options.
   */
  const RESOURCE = 9;

  /**
   * Gym visits.
   */
  const VISIT = 5;
}

?>