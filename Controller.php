<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\DashboardTextBoxes;

use Piwik\Common;
use Piwik\Piwik;
use Piwik\Plugin\Controller as PluginController;

class Controller extends PluginController
{
    public function renderTextBox()
    {
        Piwik::checkUserHasSomeViewAccess();

        $box = Common::getRequestVar('box', 1, 'int');
        if ($box < 1 || $box > 6) {
            $box = 1;
        }

        $settings = new SystemSettings();
        $title = trim($settings->getBoxTitle($box));
        $content = $settings->getBoxContent($box);

        if ($title === '') {
            $title = Piwik::translate('DashboardTextBoxes_DefaultWidgetName', $box);
        }

        return $this->renderTemplate('textBoxWidget', [
            'title' => $title,
            'content' => $content,
            'isEmpty' => trim($content) === '',
        ]);
    }
}
