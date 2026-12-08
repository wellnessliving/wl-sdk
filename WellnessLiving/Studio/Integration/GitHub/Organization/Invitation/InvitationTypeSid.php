<?php

namespace WellnessLiving\Studio\Integration\GitHub\Organization\Invitation;

/**
 * The types of an invitation to an organization of `GitHub`.
 *
 * Last used ID: 2
 */
class InvitationTypeSid
{
  /**
   * A failed invitation: it expired or `GitHub` refused it.
   *
   * @title Failed
   */
  const INVITE_EXPIRE = 1;

  /**
   * A pending invitation: it is sent and not answered yet.
   *
   * @title Pending
   */
  const INVITE_SEND = 2;
}

?>