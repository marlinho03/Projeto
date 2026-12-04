<?php

function formatarDuracao($segundos)
{
    $segundos = (int) $segundos;

    if ($segundos < 0) {
        $segundos = 0;
    }

    $horas = floor($segundos / 3600);

    $minutos = floor(
        ($segundos % 3600) / 60
    );

    $segundosRestantes =
        $segundos % 60;


    if ($horas > 0) {

        return sprintf(
            "%02d:%02d:%02d",
            $horas,
            $minutos,
            $segundosRestantes
        );
    }


    return sprintf(
        "%02d:%02d",
        $minutos,
        $segundosRestantes
    );
}



function obterIdYoutube($url)
{
    if (empty($url)) {
        return null;
    }

    $partesUrl = parse_url($url);

    if (!$partesUrl) {
        return null;
    }

    $host =
        strtolower(
            $partesUrl["host"] ?? ""
        );

    $caminho =
        $partesUrl["path"] ?? "";


    /*
     * youtube.com/watch?v=ID
     */

    if (
        strpos($host, "youtube.com") !== false &&
        $caminho === "/watch"
    ) {

        parse_str(
            $partesUrl["query"] ?? "",
            $parametros
        );

        return $parametros["v"] ?? null;
    }


    /*
     * youtu.be/ID
     */

    if (
        $host === "youtu.be" ||
        $host === "www.youtu.be"
    ) {

        return trim(
            $caminho,
            "/"
        );
    }


    /*
     * youtube.com/shorts/ID
     */

    if (
        strpos($host, "youtube.com") !== false &&
        strpos($caminho, "/shorts/") === 0
    ) {

        $partes =
            explode(
                "/",
                trim($caminho, "/")
            );

        return $partes[1] ?? null;
    }


    return null;
}



function obterThumbnailYoutube($url)
{
    $videoId =
        obterIdYoutube($url);

    if (empty($videoId)) {
        return null;
    }

    return
        "https://img.youtube.com/vi/" .
        rawurlencode($videoId) .
        "/hqdefault.jpg";
}