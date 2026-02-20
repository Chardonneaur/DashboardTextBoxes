<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\DashboardTextBoxes;

use Piwik\Piwik;
use Piwik\Widget\WidgetConfig;

class DashboardTextBoxes extends \Piwik\Plugin
{
    private const BOX_COUNT = 6;

    public function registerEvents()
    {
        return [
            'Widget.addWidgetConfigs' => 'addWidgetConfigs',
        ];
    }

    public function addWidgetConfigs(&$widgets)
    {
        if (!Piwik::isUserHasSomeViewAccess()) {
            return;
        }

        $settings = new SystemSettings();

        for ($box = 1; $box <= self::BOX_COUNT; $box++) {
            $title = $settings->getBoxTitle($box);
            if (trim($title) === '') {
                $title = Piwik::translate('DashboardTextBoxes_DefaultWidgetName', $box);
            }

            $config = new WidgetConfig();
            $config->setModule('DashboardTextBoxes');
            $config->setAction('renderTextBox');
            $config->setCategoryId('General_Dashboard');
            $config->setSubcategoryId('General_Overview');
            $config->setName($title);
            $config->setOrder(200 + $box);
            $config->setParameters(['box' => $box]);
            $widgets[] = $config;
        }
    }
}
