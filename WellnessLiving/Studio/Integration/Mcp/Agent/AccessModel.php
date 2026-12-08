<?php

namespace WellnessLiving\Studio\Integration\Mcp\Agent;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * The access of an agent of a server to the site that asks: what the site needs to let the agent in.
 *
 * @method WlModelRequest get() Gets the access of an agent to the site that asks.  Gives the title of the agent, the addresses of its servers, its public keys, and its scopes and privileges on the site that signs the request. Refuses a request that no bot of a site signs, an agent that has no rights on the site that asks, and an agent that is switched off, in this order; the code of a refusal tells the site why. A removed bot is refused before, by the signature.
 */
class AccessModel extends WlModelAbstract
{
  /**
   * The public keys of the agent, by which the site checks the signature of a token request of the agent. Each
   * element: 
   * Empty if the agent has no keys.
   *
   * <dl>
   *   <dt>string `json_jwk`</dt>
   *   <dd>The public key in the JSON Web Key format (RFC 7517).</dd>
   * 
   *   <dt>string `s_kid`</dt>
   *   <dd>The identifier of the key (`kid` of the JWK).</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_key = [];

  /**
   * The privileges of the user of the agent on the site that asks, given by the roles of the agent on that site.
   * Key is the name of a privilege, value is whether the privilege is allowed (`true`) or denied (`false`). Empty if
   * the agent has no roles there.
   *
   * @get result
   * @var array<string, bool>
   */
  public $a_privilege = [];

  /**
   * The scopes of the MCP server that the agent may get on the site that asks. Empty if the agent may get none there.
   *
   * @get result
   * @var string[]
   */
  public $a_scope = [];

  /**
   * Key of the agent: the `client_id` that the agent gives to the site.
   *
   * @get get
   * @var string
   */
  public $k_mcp_agent = '';

  /**
   * The addresses of the servers of the agent, a line per network: the site lets the agent in only from them. Empty
   * if the agent has no servers.
   *
   * @get result
   * @var string
   */
  public $s_network = '';

  /**
   * The title of the agent: who the agent is and what it is for, so that the site names it in its logs.
   *
   * @get result
   * @var string
   */
  public $text_agent = '';
}

?>