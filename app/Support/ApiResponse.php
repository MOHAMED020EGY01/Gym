<?php

namespace App\Support;

class ApiResponse
{
    public static function success($message, $status = 200, $data = [], $redirect = null)
    {
        return response()->json([
            "color" => "success",
            "status" => $status,
            "message" => $message,
            "data" => $data,
            "redirect" => $redirect
        ], $status);
    }

    public static function error($message, $status = 500, $data = [])
    {
        return response()->json([
            "color" => "danger",
            "status" => $status,
            "message" => $message,
            "data" => $data
        ]);
    }
}
