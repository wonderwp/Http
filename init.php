<?php

defined('ABSPATH') || exit;

use WonderWp\Component\DependencyInjection\Container;
use WonderWp\Component\Http\WpRequester;

add_action('wonderwp.loader.load', 'wwp_register_requester_definitions_towards_container', 10, 1);

function wwp_register_requester_definitions_towards_container(Container $container)
{
    //Http Requester
    $container['wwp.http.requester'] = function () {
        // Safe by default: internal, private and link-local addresses are rejected, on every redirect too.
        // For a trusted internal/dev API, call ->setOptions(['reject_unsafe_urls' => false]) on that request.
        return new WpRequester(['reject_unsafe_urls' => true]);
    };
}
