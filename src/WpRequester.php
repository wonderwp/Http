<?php

namespace WonderWp\Component\Http;

class WpRequester extends AbstractRequester
{
    /**
     * @param Request $request
     *
     * @return Response
     */
    public function doRequest(Request $request)
    {
        $http     = new \WP_Http();
        $response = $http->request((string)$request->getUri(), array(
            'method'  => $request->getMethod(),
            'headers' => $request->getHeaders(),
            'body'    => $request->getBody(),
        ));

        if ($response instanceof \WP_Error) {
            return new Response(500, $response->get_error_message(), [], null, $response);
        }

        return new Response($response['response']['code'], $response['response']['message'], self::headersToArray($response['headers']), $response['body']);
    }

    /** WP_Http gives a CaseInsensitiveDictionary; a pre_http_request short-circuit may give a plain array. */
    protected static function headersToArray($headers): array
    {
        $all = is_array($headers) ? $headers : (is_object($headers) && method_exists($headers, 'getAll') ? $headers->getAll() : []);

        return array_change_key_case($all, CASE_LOWER);
    }
}
