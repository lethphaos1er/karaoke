<?php
namespace App\Services;
class KaraokeService
{
    //recupération des données d'une chanson et traitement pour les rendre exploitables
    public function  processSong(array $song): array
    {
        $artist= $song['artist'];
        $title= $song['title'];

        return [
            $artist= $song['artist'],
            $title= $song['title'],
            'youtube_url' => null,
        ];
    }
}