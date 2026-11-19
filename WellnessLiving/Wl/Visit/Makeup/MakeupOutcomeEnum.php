<?php

namespace WellnessLiving\Wl\Visit\Makeup;

/**
 * What happened to the make-up pass of one cancellation of a visit where the Make-up pass section of the cancel
 * dialog was shown.
 */
class MakeupOutcomeEnum
{
  /**
   * The staff member who has the "Override make-up passes" permission chose not to issue the pass, for a
   * qualifying visit that was not at the maximum.
   */
  const DECLINE = 2;

  /**
   * The pass was issued: by the client's choice, by the policy's default without the permission, by the choice
   * "Yes, issue a pass anyway" at the maximum, or by the Late cancel exception.
   */
  const ISSUE = 1;

  /**
   * No pass is issued because the client has reached the per-client purchase limit of the pass of the policy: a hard
   * stop that nobody can pass, also a staff member with the permission (Avital Shinder, 2026-11-03, WL-96157
   * comment 404870). Only an early cancel has this outcome; a late cancel at the limit is a regular one.
   */
  const LIMIT = 4;

  /**
   * No pass is issued because the client already holds the maximum number of active passes issued by the
   * policy, and the choice (or the policy's default without the permission) was not to issue one anyway.
   */
  const MAXIMUM = 3;
}

?>