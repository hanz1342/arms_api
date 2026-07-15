<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator as CoreValidator;
use App\Http\Controllers\Controller;

class Validator extends CoreValidator {}

class BaseController extends Controller
{

    CONST NO_PERMISSION = 600;
    CONST PENDING = 601;
    CONST REJECTED = 602;
    public function response($data) {
        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Generates a JSON response with provided data.
     *
     * @param mixed $datas The data to be included in the response.
     * @return \Illuminate\Http\JsonResponse
     */
    public function responses($datas) {
        return response()->json([
            'data' => $datas
        ]);
    }

    /**
     * Generates a JSON response indicating success with an optional HTTP status code.
     *
     * @param int $status_code The HTTP status code (default is 201 - Created).
     * @return \Illuminate\Http\JsonResponse
     */
    public function responseSuccess($status_code = 201) {
        return response()->json([
            'data' => [
                'success' => true
            ]
        ], $status_code);
    }

    /**
     * Generates a JSON response for an error with a specified type, message, and HTTP status code.
     *
     * @param string $type The type of error ('not_found', 'forbidden', 'bad_request', 'internal_server').
     * @param string|null $message Custom error message (default is based on the error type).
     * @param int|null $code Custom error code (default is based on the error type).
     * @return \Illuminate\Http\JsonResponse
     */
    public function responseError($type, $message = null, $code = null) {
        $errors = [
            'not_found'         => 404,
            'forbidden'         => 403,
            'bad_request'       => 400,
            'internal_server'   => 500
        ];

        $messages = [
            'not_found'         => 'Not Found',
            'forbidden'         => 'Forbidden',
            'bad_request'       => 'Bad Request',
            'internal_server'   => 'Internal Server Error'
        ];

        return response()->json([
            'error' => [
                'message' => $message ? $message : $messages[$type],
                'code'    => $code ? $code : $errors[$type]
            ],
        ], $errors[$type]);
    }

    /**
     * Validates the provided fields based on the given rules using Laravel Validator.
     *
     * @param array $fields The data to be validated.
     * @param array $rules The validation rules.
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validateCheck($fields, $rules) {
        return Validator::make($fields, $rules);
    }

    /**
     * Retrieves the user ID from the authenticated user in the provided request.
     *
     * @param \Illuminate\Http\Request $request The HTTP request object.
     * @return int The user ID.
     */
    public function getAuthId(Request $request) {
        return $request->get('user')->id;
    }

    /**
     * Retrieves the user type from the authenticated user in the provided request.
     *
     * @param \Illuminate\Http\Request $request The HTTP request object.
     * @return string The user type.
     */
    public function getUserType(Request $request) {
        return $request->get('user')->type;
    }

    /**
     * Retrieves the province ID from the authenticated user in the provided request.
     *
     * @param \Illuminate\Http\Request $request The HTTP request object.
     * @return int The province ID.
     */
    public function getAuthProvinceId(Request $request) {
        return $request->get('user')->province_id;
    }

}