<?php

namespace WellnessLiving\Wl\Tax\Avalara;

/**
 * What the routing decided to do about one billing event.
 *
 * Every case other than {@link AvalaraRouteEnum::AVALARA} means no call is made, and they are kept apart rather
 * than collapsed into one "no" because they are not the same thing: a business in an unregistered state is a
 * state of the register that Finance changes, a foreign business is permanent, and an exempt business is a
 * decision somebody recorded. A single boolean would make all three unreadable in a report and in a log.
 *
 * Last used ID: 7.
 *
 * @method static AvalaraRouteEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static AvalaraRouteEnum constantEid(string $s_constant)
 * @method static AvalaraRouteEnum idEid(int $id)
 * @method static AvalaraRouteEnum sidEid(string $sid)
 */
class AvalaraRouteEnum
{
  /**
   * Ask Avalara: the business is in the United States, in a state that is in the register, active, and past its
   * charge start date.
   */
  const AVALARA = 5;

  /**
   * Use the existing Canadian tax and never call Avalara.
   *
   * Evaluated first, as the ticket requires. The Canadian path is not touched by this feature.
   */
  const CANADA = 1;

  /**
   * No tax and no call: the charge is in a currency other than US dollars.
   *
   * Avalara is asked about dollars only, the request always says `USD`, so the amounts of another currency would be
   * quoted and filed as dollars.
   */
  const CURRENCY = 7;

  /**
   * The switch is the way to stop the whole feature at once, so a charge made while it is off goes through with no
   * United States tax, as it did before the feature existed. It is a case of its own and not
   * {@link AvalaraRouteEnum::UNREGISTERED} because it is the one case where the register says "tax" and the charge
   * says "no tax", and everything that decides what a charge looks like - the form, the lock, the quote, the check
   * of the basket - has to see that it is the same decision. A form that offered "Calculate tax" while no quote
   * could be taken showed zero tax and charged it, and nothing said why.
   */
  const DISABLED = 6;

  /**
   * No tax and no call: the business is tax exempt.
   */
  const EXEMPT = 3;

  /**
   * No tax and no call: the business is in neither the United States nor Canada.
   */
  const FOREIGN = 2;

  /**
   * No tax and no call: the business is in the United States, but its state is absent from the register,
   * switched off, or has not reached its charge start date.
   *
   * **This is where every United States business lands while the register is empty**, which is what makes the
   * whole feature a no-op in production until Finance seeds it.
   */
  const UNREGISTERED = 4;
}

?>