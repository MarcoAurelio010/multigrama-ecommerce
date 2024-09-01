<?php

namespace App\Helpers;

class ExternalRequests
{
    public static function makeRequest($params)
    {
        $url = $params['url'];
        $body = $params['body'];
        $headers = $params['headers'];
        $method = $params['method'];
        $options = $params['options'] ?? [];

        //http://br2.php.net/manual/pt_BR/function.curl-setopt.php
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $parsedHeaders = [];
        foreach ($headers as $key => $value) {
            $parsedHeaders[] = $key . ': ' . $value;
        }
        curl_setopt($curl, CURLOPT_HTTPHEADER, $parsedHeaders);

        if ($method === 'POST') {
            curl_setopt($curl, CURLOPT_POST, true);
        } else {
            curl_setopt($curl, CURLOPT_POST, false);
        }

        if (isset($body)) {
            if (is_array($body)) {
                $body = json_encode($body);
            }
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }

        //Debug
        curl_setopt($curl, CURLOPT_VERBOSE, true);
        curl_setopt($curl, CURLINFO_HEADER_OUT, true);

        /* $streamVerboseHandle = fopen('php://temp', 'w+');
        curl_setopt($curl, CURLOPT_STDERR, $streamVerboseHandle); */

        // Adiciona as opções passadas
        // Sobrescreve as opções padrão se houver conflito
        if ($options) {
            foreach ($options as $option => $value) {
                curl_setopt($curl, $option, $value);
            }
        }

        $data = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        var_dump($data);

        $info = curl_getinfo($curl);
        print_r($info['request_header']);
        print("===========");
        print_r($body);

        if ($headers['Content-Type'] === 'application/json') {
            $data = json_decode($data);
        }
        /* //Debug part 2
        if ($data == FALSE) {
            printf(
                "cUrl error (#%d): %s<br>\n",
                curl_errno($curl),
                htmlspecialchars(curl_error($curl))
            );
        }

        rewind($streamVerboseHandle);
        $verboseLog = stream_get_contents($streamVerboseHandle);

        echo "cUrl verbose information:\n", "<pre>", htmlspecialchars($verboseLog), "</pre>\n";
 */
        curl_close($curl);

        return [
            'data' => $data,
            'http_code' => $http_code,
        ];
    }
}
