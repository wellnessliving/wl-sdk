<?php

namespace WellnessLiving\Wl\Lead\Stage;

/**
 * Who manages the lead stages of the locations of an Enterprise.
 *
 * The value is chosen by the Enterprise Headquarters in the setting "Lead stages are managed by" and is stored as
 *
 * Last used ID: 2.
 */
class LeadStageManagerSid
{
  /**
   * Each location manages its own lead stages, also after the Enterprise Headquarters pushed its stages to it.
   *
   * @title Each location
   */
  const EACH_LOCATION = 1;

  /**
   * The Enterprise Headquarters manages the lead stages. A location that received a push can view its stages, but
   * its staff can not add, rename, reorder or delete them.
   *
   * @title Enterprise Headquarters
   */
  const HEADQUARTERS = 2;
}

?>