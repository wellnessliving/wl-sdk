<?php

namespace WellnessLiving\Studio\Integration\GitHub\Organization;

/**
 * The types of the access of an account to an organization of `GitHub`.
 *
 * Last used ID: 2
 */
class UserTypeSid
{
  /**
   * A member of the organization: an owner too.
   *
   * @title Member
   */
  const MEMBER = 1;

  /**
   * An outside collaborator: an account that is not a member of the organization and has an access to some of its
   * repositories.
   *
   * @title Outside collaborator
   */
  const OUTSIDE_COLLABORATOR = 2;
}

?>