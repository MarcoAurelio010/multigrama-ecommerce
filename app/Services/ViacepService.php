<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class ViacepService
{
    const URL = 'https://viacep.com.br/ws/';

    /**
     * Get address by zip code
     * @param string $zip
     * @return array $address
     * @throws $Exception
     */
    public function getAddress($zip)
    {
        try {
            $zip = $this->formatZipCode($zip);
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json'
            ])->get(self::URL . "$zip/json");
            $data = json_decode($response->getBody(), true);
            if (array_key_exists('erro', $data ?? []) || $data === null) {
                throw new Exception("Erro ao consultar este cep.", 1);
            }
            return $data;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Format zip code.
     * @param string $zip
     * @return string $zip
     * @throws Exception
     */
    public function formatZipCode($zip)
    {
        $zip = preg_replace("/[^0-9]/", "", $zip);
        if (strlen($zip < 7)) {
            throw new Exception("CEP inválido para consulta.", 1);
        }
        return $zip;
    }
}
