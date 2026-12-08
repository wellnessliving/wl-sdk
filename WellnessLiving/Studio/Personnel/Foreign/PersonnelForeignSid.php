<?php

namespace WellnessLiving\Studio\Personnel\Foreign;

/**
 * List of systems with which integration is implemented.
 */
class PersonnelForeignSid
{
  /**
   * Fisheye system.
   */
  const FISHEYE = 1;

  /**
   * `GitHub` system. The alias of a staff member is the numeric identifier of the account in `GitHub`
   */
  const GITHUB = 3;

  /**
   * Jira system.
   */
  const JIRA = 2;
}

?>