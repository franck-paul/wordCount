<?php

/**
 * @brief wordCount, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul and contributors
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

namespace Dotclear\Plugin\wordCount;

use Dotclear\App;
use Dotclear\Helper\Html\Form\Checkbox;
use Dotclear\Helper\Html\Form\Div;
use Dotclear\Helper\Html\Form\Fieldset;
use Dotclear\Helper\Html\Form\Form;
use Dotclear\Helper\Html\Form\Label;
use Dotclear\Helper\Html\Form\Legend;
use Dotclear\Helper\Html\Form\Number;
use Dotclear\Helper\Html\Form\Para;
use Dotclear\Helper\Html\Form\Submit;
use Dotclear\Helper\Html\Html;
use Dotclear\Helper\Process\TraitProcess;
use Exception;

class Manage
{
    use TraitProcess;

    /**
     * Initializes the page.
     */
    public static function init(): bool
    {
        return self::status(My::checkContext(My::MANAGE));
    }

    /**
     * Processes the request(s).
     */
    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        // Saving new configuration
        if (!empty($_POST['saveconfig'])) {
            try {
                $settings = My::settings();

                $active      = !empty($_POST['active']);
                $details     = !empty($_POST['details']);
                $wpm         = is_numeric($wpm = $_POST['wpm']) ? (int) $wpm : My::DEFAULT_WPM;
                $autorefresh = !empty($_POST['autorefresh']);
                $timeout     = is_numeric($timeout = $_POST['timeout']) ? (int) $timeout : My::DEFAULT_INTERVAL;

                $settings->put('active', $active, App::blogWorkspace()::NS_BOOL);
                $settings->put('details', $details, App::blogWorkspace()::NS_BOOL);
                $settings->put('wpm', $wpm, App::blogWorkspace()::NS_INT);
                $settings->put('autorefresh', $autorefresh, App::blogWorkspace()::NS_BOOL);
                $settings->put('timeout', $timeout, App::blogWorkspace()::NS_INT);

                App::blog()->triggerBlog();
                App::backend()->notices()->addSuccessNotice(__('Configuration successfully updated.'));
                My::redirect();
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        return true;
    }

    /**
     * Renders the page.
     */
    public static function render(): void
    {
        if (!self::status()) {
            return;
        }

        // Getting current parameters
        $settings = My::settings();

        $active      = $settings->getBool('active', false);
        $details     = $settings->getBool('details', false);
        $wpm         = $settings->getInt('wpm', false) ?: My::DEFAULT_WPM;
        $autorefresh = $settings->getBool('autorefresh', false);
        $timeout     = $settings->getInt('timeout', false) ?: My::DEFAULT_INTERVAL;

        App::backend()->page()->openModule(
            My::name(),
            App::backend()->page()->jsConfirmClose('options-form')
        );

        echo App::backend()->page()->breadcrumb(
            [
                Html::escapeHTML(App::blog()->name()) => '',
                __('Word Count')                      => '',
            ]
        );
        echo App::backend()->notices()->getNotices();

        echo (new Div('options'))
            ->items([
                (new Form('options-form'))
                ->action(App::backend()->getPageURL())
                ->method('post')
                ->fields([
                    (new Para())->items([
                        (new Checkbox('active', $active))
                            ->value(1)
                            ->label((new Label(__('Enable Word Count for this blog'), Label::INSIDE_TEXT_AFTER))),
                    ]),
                    (new Fieldset())
                        ->legend((new Legend(__('Options'))))
                        ->fields([
                            (new Para())->items([
                                (new Checkbox('details', $details))
                                    ->value(1)
                                    ->label((new Label(__('Show details (excerpt and content)'), Label::INSIDE_TEXT_AFTER))),
                            ]),
                            (new Para())->items([
                                (new Number('wpm', 1, 9999, $wpm))
                                    ->label((new Label(__('Average words per minute (reading, usually 230):'), Label::INSIDE_TEXT_BEFORE))),
                            ]),
                            (new Para())->items([
                                (new Checkbox('autorefresh', $autorefresh))
                                    ->value(1)
                                    ->label((new Label(__('Auto refresh counters'), Label::INSIDE_TEXT_AFTER))),
                            ]),
                            (new Para())->items([
                                (new Number('timeout', 15, 999, $timeout))
                                    ->label((new Label(__('Autorefresh interval in seconds (usually 60):'), Label::INSIDE_TEXT_BEFORE))),
                            ]),
                        ]),
                    (new Para())->items([
                        (new Submit(['saveconfig'], __('Save')))
                            ->accesskey('s'),
                        ... My::hiddenFields(),
                    ]),
                ]),
            ])
            ->render();

        App::backend()->page()->closeModule();
    }
}
