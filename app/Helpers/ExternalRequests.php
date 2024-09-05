<?php

namespace App\Helpers;

class ExternalRequests
{
    // ** IMPORTANTE **
    // Se marcado pode causar infinite loading em algumas telas
    const DEBUG = false;

    public static function makeRequest($params)
    {
        $url = $params['url'];
        $body = $params['body'] ?? [];
        $headers = $params['headers'];
        $method = $params['method'];
        $options = $params['options'] ?? [];

        //http://br2.php.net/manual/pt_BR/function.curl-setopt.php
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        if ($method === 'POST') {
            curl_setopt($curl, CURLOPT_POST, true);
        }
        if (count($body) > 0) {
            if (is_array($body)) {
                $body = json_encode($body);
            }
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }

        $streamVerboseHandle = null;
        if (self::DEBUG) {
            curl_setopt($curl, CURLOPT_VERBOSE, true);
            curl_setopt($curl, CURLINFO_HEADER_OUT, true);

            $streamVerboseHandle = fopen('php://temp', 'w+');
            curl_setopt($curl, CURLOPT_STDERR, $streamVerboseHandle);
        }

        // Adiciona as opções passadas
        // Sobrescreve as opções padrão se houver conflito
        if ($options) {
            foreach ($options as $option => $value) {
                curl_setopt($curl, $option, $value);
            }
        }

        $data = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);

        if (self::DEBUG) {
            // print_r($url);
            // print_r('<br>');
            // print_r($headers);
            // print_r('<br>');
            // print_r($method);
            // print_r('<br>');
            print_r(curl_getinfo($curl));
            print_r('<br> BODY:');
            print_r($body);
            // print_r('<br>');
            // print_r('http ' . $http_code);
            print_r('<br> RESPONSE:');
            print_r($data);
            // print_r('<br>');
            // print_r($error);
            // print_r('<br>');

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
        }
        curl_close($curl);

        return [
            'data' => json_decode($data, true),
            'http_code' => $http_code,
        ];
    }
}
