<?php

function queryDisk(string $urlQuery, array $arrQuery = [], string $methodQuery = 'GET', $token = ''): array
{
    if($methodQuery == 'POST') {
        $fullUrlQuery = $urlQuery;
    } else {
        $fullUrlQuery = $urlQuery . '?' . http_build_query($arrQuery);
    }

    $ch = curl_init($fullUrlQuery);
    switch ($methodQuery) {
        case 'PUT':
            curl_setopt($ch, CURLOPT_PUT, true);
            break;
        case 'POST':
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($arrQuery));
            break;
        case 'DELETE':
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            break;
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: OAuth ' . $token]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HEADER, false);
    $resultQuery = curl_exec($ch);
    curl_close($ch);

    return (!empty($resultQuery)) ? json_decode($resultQuery, true) : [];
}

function resources(array $arrParams, string $typeDir = ''): array
{
    switch ($typeDir) {
        case 'trash':
            $urlQuery = 'https://cloud-api.yandex.net/v1/disk/trash/resources';
            break;
        case 'standart':
            $urlQuery = 'https://cloud-api.yandex.net/v1/disk/resources';
            break;
        case 'directory':
            $urlQuery = 'https://cloud-api.yandex.net/v1/disk/resources';
            break;
    }

    return queryDisk($urlQuery, $arrParams);
}

function getInfo(): array
{   
    $urlQuery = 'https://cloud-api.yandex.net/v1/disk/';
    return queryDisk($urlQuery);
}


function resourcesCreateDir(array $arrParams): array
{
    $urlQuery = 'https://cloud-api.yandex.net/v1/disk/resources/';
    return queryDisk($urlQuery, $arrParams, 'PUT');
}

function resourcesUpload(string $filePath, string $dirPath = ''): string
{
    $arrParams = [
        'path' => $dirPath . basename($filePath),
        'overwrite' => 'true',
    ];

    $urlQuery = 'https://cloud-api.yandex.net/v1/disk/resources/upload';
    $resultQuery = queryDisk($urlQuery, $arrParams);

    if (empty($resultQuery['error'])) {
        $fp = fopen($filePath, 'r');
    
        $ch = curl_init($resultQuery['href']);
        curl_setopt($ch, CURLOPT_PUT, true);
        curl_setopt($ch, CURLOPT_UPLOAD, true);
        curl_setopt($ch, CURLOPT_INFILESIZE, filesize($filePath));
        curl_setopt($ch, CURLOPT_INFILE, $fp);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    
        return $http_code;
    } else {
        return $resultQuery['message'];
    }
}

function resourcesDelete(array $arrParams): array
{
    $urlQuery = 'https://cloud-api.yandex.net/v1/disk/resources/';
    return queryDisk($urlQuery, $arrParams, 'DELETE');
}

?>