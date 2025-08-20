<?php
/**
 * Plugin Name: Site Status
 * Description: This plugin displays Website Status
 * Version: 1.0.0
 */
if(!defined("ABSPATH")){
    exit;
}
if(!defined("SITE_HEALTH_PLUGIN_VERSION")){
    define("SITE_HEALTH_PLUGIN_VERSION","1.0.0");
}
if(!defined("SITE_HEALTH_PLUGIN_DIR_PATH")){
    define("SITE_HEALTH_PLUGIN_DIR_PATH",plugin_dir_path(__FILE__));
}
if(!defined("SITE_HEALTH_PLUGIN_URL_PATH")){
    define("SITE_HEALTH_PLUGIN_DIR_URL",plugin_dir_url(__FILE__));
}
require_once SITE_HEALTH_PLUGIN_DIR_PATH . "inc/scripts.php";