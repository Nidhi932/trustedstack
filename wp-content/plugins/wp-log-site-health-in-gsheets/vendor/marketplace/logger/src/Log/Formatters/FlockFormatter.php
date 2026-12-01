<?php

namespace Marketplace\Logger\Log\Formatters;

use Monolog\Formatter\HtmlFormatter;

class FlockFormatter extends HtmlFormatter
{
    protected function addTitle(string $title, int $level): string
    {
        $title = htmlspecialchars($title, ENT_NOQUOTES, 'UTF-8');
        $html = '<style>* {font-family: -apple-system,BlinkMacSystemFont,"Segoe UI","Noto Sans",Helvetica,Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji";margin: 0;padding: 0;font-size: 14px;}</style>';
        $html .= '<h1 style="background: ' . $this->logLevels[$level] . ';color: #ffffff;" class="monolog-output">' . $title . '</h1>';
        return $html;
    }

    protected function addRow(string $th, string $td = ' ', bool $escapeTd = true): string
    {
        $th = htmlspecialchars($th, ENT_NOQUOTES, 'UTF-8');
        if ($escapeTd) {
            $td = '<pre>' . htmlspecialchars($td, ENT_NOQUOTES, 'UTF-8') . '</pre>';
        }
        return "<tr style=\"text-align: left;\">\n<th style=\"vertical-align: top;background: #ccc;color: #000\" width=\"100\">$th:</th>\n<td style=\"text-align: left;vertical-align: top;background: #eee;color: #000\">" . $td . "</td>\n</tr>";
    }
}