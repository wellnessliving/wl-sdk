<?php

namespace WellnessLiving\Wl\Tax\Avalara;

/**
 * The Avalara tax codes WellnessLiving sells under.
 *
 * Avalara's own vocabulary has hundreds of codes, but the set WellnessLiving uses is small and closed, and every one
 * of them is a decision somebody took about what a product is. So a code is a case here rather than a string in a
 * map: a code that is not a case cannot be sent, and a case that nobody has assigned to a product is visible.
 *
 * {@link AvalaraTaxCodeEnum::UNCLASSIFIED} is a state with a name, not an absence. It means Finance has not said
 * what this is, and a charge that contains it fails instead of being taxed as something it is not. It used to be a
 * bare `null` in the maps, which nothing could search for.
 *
 * The enum is integer-backed because that is the only kind `EnumTrait` supports; the code Avalara is sent comes
 * Cases are not stored anywhere, so the numbers are free to be what they
 * are.
 *
 * Last used ID: 2.
 */
class AvalaraTaxCodeEnum
{
  /**
   * Electronically delivered software, which is what the acceptance criteria cover.
   */
  const SOFTWARE = 1;

  /**
   * Nobody has said what this is yet. Never sent to Avalara.
   */
  const UNCLASSIFIED = 2;
}

?>