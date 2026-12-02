<?php

namespace App\Models;

use DateTimeImmutable;
use RuntimeException;
use SimpleXMLElement;

/** Obtém e normaliza notícias recentes de um feed RSS externo. */
class NoticiaService
{
    /** Endereço HTTPS do feed de notícias consultado pelo serviço. */
    private const FEED_URL = 'https://news.google.com/rss/search?q=viol%C3%AAncia+contra+mulheres+OR+feminic%C3%ADdio+OR+%22viol%C3%AAncia+dom%C3%A9stica%22&hl=pt-BR&gl=BR&ceid=BR:pt-419';
    /** Limite de itens exibidos na página de notícias. */
    private const MAX_NEWS = 12;

    /** Busca o RSS, valida os links e devolve itens prontos para a view. */
    public static function buscarNoticias(): array
    {
        $curl = curl_init(self::FEED_URL);

        if ($curl === false) {
            throw new RuntimeException('Não foi possível iniciar a conexão com o feed de notícias.');
        }

        $configured = curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_MAXFILESIZE => 1048576,
            CURLOPT_USERAGENT => 'entrenos-noticias/1.0',
            CURLOPT_HTTPHEADER => ['Accept: application/rss+xml, application/xml, text/xml'],
        ]);

        if (!$configured) {
            curl_close($curl);
            throw new RuntimeException('Não foi possível configurar a conexão com o feed de notícias.');
        }

        $xml = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        if (!is_string($xml)) {
            throw new RuntimeException('Falha ao buscar o feed de notícias: ' . $curlError);
        }

        if ($status < 200 || $status >= 300) {
            throw new RuntimeException('O feed de notícias respondeu com HTTP ' . $status . '.');
        }

        $previousLibxmlSetting = libxml_use_internal_errors(true);
        try {
            $feed = simplexml_load_string(
                $xml,
                SimpleXMLElement::class,
                LIBXML_NONET | LIBXML_NOCDATA
            );
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousLibxmlSetting);
        }

        if (!$feed instanceof SimpleXMLElement || !isset($feed->channel)) {
            throw new RuntimeException('O feed de notícias retornou um RSS inválido.');
        }

        $noticias = [];
        foreach ($feed->channel->item as $item) {
            $titulo = trim((string) $item->title);
            $link = trim((string) $item->link);
            $scheme = parse_url($link, PHP_URL_SCHEME);

            if (
                $titulo === ''
                || !filter_var($link, FILTER_VALIDATE_URL)
                || !in_array(strtolower((string) $scheme), ['http', 'https'], true)
            ) {
                continue;
            }

            $data = 'Data não informada';
            $publishedAt = trim((string) $item->pubDate);
            if ($publishedAt !== '') {
                try {
                    $data = (new DateTimeImmutable($publishedAt))->format('d/m/Y H:i');
                } catch (\Exception $exception) {
                    $data = 'Data não informada';
                }
            }

            $fonte = trim((string) $item->source);
            $noticias[] = [
                'titulo' => $titulo,
                'link' => $link,
                'fonte' => $fonte !== '' ? $fonte : 'Google Notícias',
                'data' => $data,
            ];

            if (count($noticias) >= self::MAX_NEWS) {
                break;
            }
        }

        return [
            'noticias' => $noticias,
            'ultimaAtualizacao' => (new DateTimeImmutable())->format('d/m/Y H:i'),
        ];
    }
}
