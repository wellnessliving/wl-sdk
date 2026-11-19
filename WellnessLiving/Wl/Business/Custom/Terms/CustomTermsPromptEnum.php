<?php

namespace WellnessLiving\Wl\Business\Custom\Terms;

/**
 * The state of the business-type prompt of Custom Terms ("Use the usual terms for [business type]?") of a business.
 *
 * A business that has no stored value is in the state
 * {@link CustomTermsPromptEnum::ASK}: the owner has not been asked yet.
 */
class CustomTermsPromptEnum
{
  /**
   * The owner has not answered yet.
   */
  const ASK = 1;

  /**
   * The business is not asked, and its words follow the preset of its business type: the owner chose "Use these
   * terms", the system applied the preset when the business was created, or the business saved its terms without
   * being asked.
   */
  const AUTO = 3;

  /**
   * The owner chose "Keep current terms", closed the prompt or pressed Escape.
   */
  const KEEP = 4;
}

?>