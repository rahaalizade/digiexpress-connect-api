<?php

namespace App\Services;

use App\Exceptions\CandoException;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;

class CandoService
{
    public function GetJobsList()
    {
        try {
            $client = new Client();
            $response = $client->request('POST', $this->baseUrl("GetCompanyCareerPageJobList"), [
                RequestOptions::JSON => [
                    "Take" => 100,
                    "PageNumber" => 1,
                ],
                RequestOptions::HEADERS => [
                    "Companyapikey" => config("app.cando_api_key")
                ]
            ]);


            if ($response->getStatusCode() == 200) {
                return json_decode($response->getBody()->getContents(), true);
            }

            $response->throw();
        } catch (\Throwable $e) {
            throw new CandoException($e->getMessage(), $e);
        }

        return [];
    }

    public function GetJob($jobId)
    {
        try {
            $client = new Client();
            $response = $client->request('GET', $this->baseUrl("GetCompanyCareerPageJobPageInfo/$jobId"), [
                RequestOptions::HEADERS => [
                    "Companyapikey" => config("app.cando_api_key")
                ]
            ]);


            if ($response->getStatusCode() == 200) {
                return json_decode($response->getBody()->getContents(), true);
            }

            $response->throw();
        } catch (\Throwable $e) {
            throw new CandoException($e->getMessage(), $e);
        }

        return [];
    }

    public function GetDepartments()
    {
        try {
            $client = new Client();
            $response = $client->request('GET', $this->baseUrl("GetCompanyCareerPageDepartmentList"), [
                RequestOptions::HEADERS => [
                    "Companyapikey" => config("app.cando_api_key")
                ]
            ]);


            if ($response->getStatusCode() == 200) {
                return json_decode($response->getBody()->getContents(), true);
            }

            $response->throw();
        } catch (\Throwable $e) {
            throw new CandoException($e->getMessage(), $e);
        }

        return [];
    }

    public function GetAHRI($outdoor_model, $inside_model, $furnace_model)
    {
        if ($outdoor_model == null | $inside_model == null) {
            return [];
        }

        try {
            $client = new Client();
            $response = $client->request('GET', $this->baseUrl("v1/get-ahri"), [
                RequestOptions::QUERY => [
                    'outside_model' => $outdoor_model,
                    'inside_model' => $inside_model,
                    'furnace_model' => $furnace_model,
                ],
            ]);


            if ($response->getStatusCode() == 200) {
                return json_decode($response->getBody()->getContents(), true);
            }

            $response->throw();
        } catch (\Throwable $e) {
            throw new CandoException($e->getMessage(), $e);
        }

        return [];
    }

    private function baseUrl($url)
    {
        return rtrim(config("app.cando_url"), '/') . "/$url";
    }
}
