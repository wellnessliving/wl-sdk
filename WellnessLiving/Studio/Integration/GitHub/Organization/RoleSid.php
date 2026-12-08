<?php

namespace WellnessLiving\Studio\Integration\GitHub\Organization;

/**
 * The roles of a member in an organization of `GitHub`. An outside collaborator has no role.
 *
 * Last used ID: 2
 */
class RoleSid
{
  /**
   * A member of the organization.
   *
   * @title Member
   */
  const MEMBER = 1;

  /**
   * An owner of the organization: a member who manages it.
   *
   * @title Owner
   */
  const OWNER = 2;
}

?>