<?php

namespace App\Actions;

use Embed\Embed;
use Embed\Http\CurlClient;
use Throwable;
use Embed\Http\Crawler;

class ExtraerDatosEmbed
{
    /**
     * @return array{
     *     ok: bool,
     *     titulo: ?string,
     *     descripcion: ?string,
     *     plataforma: ?string,
     *     imagen_url: ?string,
     *     embed_html: ?string,
     *     error: ?string,
     *     }
     */

    public static function execute(string $url): array
    {
        try {
            $client = new CurlClient();
            $client->setSettings([
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                'follow_location' => true,
                'verify_ssl' => ! app()->isLocal(),
                'timeout' => 29,
            ]);

            $crawler = new Crawler($client);
            $embed = new Embed($crawler);
            $info = $embed->get($url);

            return [
                'ok' => true,
                'titulo' => filled($info->title) ? trim($info->title) : null,
                'descripcion' => filled($info->description) ? trim($info->description) : null,
                'plataforma' => filled($info->providerName) ? trim($info->providerName) : null,
                'imagen_url' => $info->image !== null ? (string) $info->image : null,
                'embed_html' => $info->code?->html,
                'error' => null,
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'titulo' => null,
                'descripcion' => null,
                'plataforma' => null,
                'imagen_url' => null,
                'embed_html' => null,
                'error' => $e->getMessage(),
            ];
        }
    }
}
