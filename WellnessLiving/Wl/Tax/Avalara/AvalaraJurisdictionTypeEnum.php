<?php

namespace WellnessLiving\Wl\Tax\Avalara;

/**
 * Types of a tax jurisdiction, as Avalara reports them.
 *
 * Stored in the `id_juris_
 *
 * The type is a part of the identity of a jurisdiction and not a label: Avalara's `jurisCode` is only unique
 * together with it, so two jurisdictions of different types may carry the same code, and collapsing them into one
 * {@link \RsTaxSql} row would break both per-jurisdiction refunding and the attribution of what WellnessLiving
 * remits to each authority.
 *
 * Last used ID: 4.
 *
 * @method static AvalaraJurisdictionTypeEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static AvalaraJurisdictionTypeEnum constantEid(string $s_constant)
 * @method static AvalaraJurisdictionTypeEnum idEid(int $id)
 * @method static AvalaraJurisdictionTypeEnum sidEid(string $sid)
 */
class AvalaraJurisdictionTypeEnum
{
  /**
   * A city tax.
   */
  const CITY = 3;

  /**
   * A county tax.
   */
  const COUNTY = 2;

  /**
   * A special district tax, such as a transit or a stadium district.
   */
  const SPECIAL = 4;

  /**
   * A state tax.
   */
  const STATE = 1;
}

?>