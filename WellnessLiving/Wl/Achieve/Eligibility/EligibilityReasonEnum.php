<?php

namespace WellnessLiving\Wl\Achieve\Eligibility;

/**
 * The reason a health-offer eligibility check returned not eligible (WL-95593).
 *
 * One reason is recorded with every not-eligible answer, so support and the funnel can tell why a client did not see
 * an offer. State and business-category reasons are kept apart on purpose (WL-95593, Part C, requirement 12).
 *
 * @method static EligibilityReasonEnum idEid(int $id)
 * @method static EligibilityReasonEnum sidEid(string $sid)
 */
class EligibilityReasonEnum
{
  /**
   * The account holder is below the offer policy's minimum age for their state.
   *
   * @title Under the minimum age
   */
  const AGE_UNDER = 1;

  /**
   * The account holder has no usable date of birth, so their age cannot be evaluated.
   *
   * @title Age unknown
   */
  const AGE_UNKNOWN = 2;

  /**
   * An in-app request named no business the client is currently viewing.
   *
   * @title No current business
   */
  const BUSINESS_NOT_PROVIDED = 3;

  /**
   * The viewed business has not been a paying customer long enough for the offer policy.
   *
   * @title Business too new
   */
  const BUSINESS_TOO_NEW = 4;

  /**
   * The viewed business has no classified category, so it cannot be on the allowlist.
   *
   * @title Business category not classified
   */
  const CATEGORY_UNCLASSIFIED = 5;

  /**
   * No client record could be found for the request.
   *
   * @title Client not found
   */
  const CLIENT_NOT_FOUND = 6;

  /**
   * The client has already converted on the offer and is in the program.
   *
   * @title Already in the program
   */
  const CONVERTED = 7;

  /**
   * A dependency the check needs was unavailable, so the answer is fail-closed.
   *
   * @title A dependency is unavailable
   */
  const DEPENDENCY_UNAVAILABLE = 8;

  /**
   * The offer policy excludes enterprise businesses and the viewed business is one.
   *
   * @title Enterprise business
   */
  const ENTERPRISE_BUSINESS = 9;

  /**
   * The client has been shown the offer as many times as the offer policy allows.
   *
   * @title Exposure limit reached
   */
  const EXPOSURE_LIMIT = 10;

  /**
   * The request acts on behalf of a profile linked beneath the account holder, never eligible.
   *
   * @title Linked profile
   */
  const LINKED_PROFILE = 11;

  /**
   * The offer policy requires named-business scope and the viewed business is not in scope.
   *
   * @title Business not in scope
   */
  const NOT_IN_NAMED_SCOPE = 12;

  /**
   * The offer policy has a category allowlist and the viewed business is not on it.
   *
   * @title Business not on the allowlist
   */
  const NOT_ON_ALLOWLIST = 13;

  /**
   * A promotional send requires promotional-push consent and the client has not given it.
   *
   * @title No promotional consent
   */
  const NO_CONSENT = 14;

  /**
   * The client is a member of no business.
   *
   * @title No business membership
   */
  const NO_MEMBERSHIP = 15;

  /**
   * The account holder has not accepted the current Achieve terms of use.
   *
   * @title Terms not accepted
   */
  const NO_TERMS = 16;

  /**
   * The offer is switched off: its policy's kill switch is off, so no client is eligible (AH-9). Its value is 22,
   * the next free number, and stays, because the identifier is recorded and returned; only its name sorts it here.
   *
   * @title Offer switched off
   */
  const OFFER_DISABLED = 22;

  /**
   * The client's state is recorded but is outside the United States.
   *
   * @title Outside the United States
   */
  const OUTSIDE_US = 17;

  /**
   * The client closed the slide-out for this offer within the offer policy's hidden period.
   *
   * @title Slide-out recently closed
   */
  const SLIDEOUT_CLOSED = 18;

  /**
   * The client's state is not on the offer policy's list of operating states.
   *
   * @title State not operating
   */
  const STATE_NOT_OPERATING = 19;

  /**
   * The client's state could not be determined from their record.
   *
   * @title State unknown
   */
  const STATE_UNKNOWN = 20;

  /**
   * The viewed business is of a type on the offer policy's exclusion list.
   *
   * @title Business type excluded
   */
  const TYPE_EXCLUDED = 21;
}

?>