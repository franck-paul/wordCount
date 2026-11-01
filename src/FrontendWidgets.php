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
use Dotclear\Database\MetaRecord;
use Dotclear\Helper\Html\Form\Para;
use Dotclear\Helper\Html\Form\Text;
use Dotclear\Helper\Html\Html;
use Dotclear\Plugin\widgets\WidgetsElement;

class FrontendWidgets
{
    /**
     * Render widget
     *
     * @param      WidgetsElement  $widgetsElement      The widget
     */
    public static function widgetWordCount(WidgetsElement $widgetsElement): string
    {
        if ($widgetsElement->isOffline()) {
            // Widget offline
            return '';
        }

        $where = is_numeric($where = $widgetsElement->get('where')) ? (int) $where : My::WIDGET_POSTS_AND_PAGES;
        switch (App::url()->getType()) {
            case 'post':
                if ($where !== My::WIDGET_POSTS_AND_PAGES && $where !== My::WIDGET_POSTS_ONLY) {
                    // Don't display for post
                    return '';
                }

                break;
            case 'pages':
                if ($where !== My::WIDGET_POSTS_AND_PAGES && $where !== My::WIDGET_PAGES_ONLY) {
                    // Don't display for page
                    return '';
                }

                break;
            default:
                // Other contexts, not managed here
                return '';
        }

        // Get widget title
        $res = ($widgetsElement->getTitle() !== '' ? $widgetsElement->renderTitle(Html::escapeHTML($widgetsElement->getTitle())) . "\n" : '');

        // Get counters
        $settings = My::settings();

        if (App::frontend()->context()->posts instanceof MetaRecord) {
            $wpm = is_numeric($wpm = $widgetsElement->get('wpm')) ? (int) $wpm : ($settings->getInt('wpm', false) ?: My::DEFAULT_WPM);

            $excerpt = App::frontend()->context()->posts->getExcerpt();
            $content = App::frontend()->context()->posts->getContent();

            $counters = Helper::getCounters(
                $excerpt . ' ' . $content,
                $wpm,
                true,
                (bool) $widgetsElement->get('chars'),
                (bool) $widgetsElement->get('words'),
                (bool) $widgetsElement->get('folios'),
                (bool) $widgetsElement->get('time'),
                (bool) $widgetsElement->get('list')
            );

            // Assemble
            if (!(bool) $widgetsElement->get('list')) {
                $counters = (new Para())
                    ->items([
                        (new Text(null, $counters)),
                    ])
                ->render();
            }

            $res .= $counters;
        }

        // Return final markup
        return $widgetsElement->renderDiv($widgetsElement->getContentOnly(), implode(' ', ['wordcount', $widgetsElement->getClass()]), '', $res);
    }
}
