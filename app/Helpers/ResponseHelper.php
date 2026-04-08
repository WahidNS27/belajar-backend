<?php
namespace App\Helpers;

class ResponseHelper
{

    public static function success($message, $data = null, $code = 200)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    public static function error($message = "Error", $errors = null, $status = 400)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'errors' => $errors
        ], $status);
    }
}
