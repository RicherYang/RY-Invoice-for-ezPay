<?php

namespace RY\Invoice\Ezpay;

defined('ABSPATH') or exit;

final class Updater
{
    private static ?self $_instance = null;

    public static function instance(): Updater
    {
        if (null === self::$_instance) {
            self::$_instance = new self();
            self::$_instance->do_init();
        }

        return self::$_instance;
    }

    protected function do_init(): void
    {
        add_filter('update_plugins_ry-plugin.com', [$this, 'update_plugin'], 10, 2);

        add_filter('plugins_api', [$this, 'modify_plugin_details'], 10, 3);
    }

    public function update_plugin($update, $plugin_data)
    {
        if (Main::PLUGIN_NAME !== $plugin_data['Name']) {
            return $update;
        }

        $version_info = LinkServer::instance()->check_version();
        return is_array($version_info) ? $version_info : false;
    }

    public static function modify_plugin_details($result, $action, $args)
    {
        if ($action !== 'plugin_information') {
            return $result;
        }

        if ($args->slug !== 'ry-invoice-for-ezpay') {
            return $result;
        }

        $response = LinkServer::instance()->get_info();
        if (is_array($response)) {
            return (object) $response;
        }

        return $result;
    }
}
