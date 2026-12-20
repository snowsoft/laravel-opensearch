<?php

namespace Matthewbdaly\LaravelOpensearch\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Controller for Opensearch XML file
 */
class OpensearchController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Return Opensearch XML file
     *
     * @return Illuminate\Http\Response
     */
    public function index()
    {
        $config = config('opensearch', []);
        $shortname = htmlspecialchars((string) ($config['shortname'] ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $description = htmlspecialchars((string) ($config['description'] ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $template = htmlspecialchars((string) ($config['template'] ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $content = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            . "<OpenSearchDescription xmlns:moz=\"http://www.mozilla.org/2006/browser/search/\" xmlns=\"http://a9.com/-/spec/opensearch/1.1/\">\n"
            . "   <ShortName>{$shortname}</ShortName>\n"
            . "   <Description>{$description}</Description>\n"
            . "   <InputEncoding>UTF-8</InputEncoding>\n"
            . "   <Url method=\"get\" type=\"text/html\" template=\"{$template}\"/>\n"
            . "</OpenSearchDescription>";

        return response($content, 200)
            ->header('Content-Type', 'application/opensearchdescription+xml; charset=UTF-8')
            ->header('X-Content-Type-Options', 'nosniff');
    }
}
