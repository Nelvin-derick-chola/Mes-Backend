<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    public function success($data = null, string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'errors' => null,
        ], $status);
    }
    
    /**
     * Return an error response
     * 
     * @param string $message The error message
     * @param array|string|null $errors Additional error details
     * @param int $status HTTP status code
     */
    public function error(string $message = 'Error', $errors = null, int $status = 400): JsonResponse
    {
        // ✅ Convert errors to array if it's not already
        $errorArray = null;
        if ($errors !== null) {
            if (is_array($errors)) {
                $errorArray = $errors;
            } else {
                $errorArray = ['error' => (string) $errors];
            }
        }
        
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'errors' => $errorArray,
        ], $status);
    }
}


















// namespace App\Traits;
// use Illuminate\Http\JsonResponse;

// trait ApiResponseTrait
// {
//     protected function success($data, string $message = 'Success', int $code = 200): JsonResponse
//     {
//         return response()->json([
//             'success' => true,
//             'message' => $message,
//             'data' => $data,
//             'errors' => null,
//         ], $code);
//     }
    
//     protected function error(string $message, array $errors = [], int $code = 422): JsonResponse
//     {
//         return response()->json([
//             'success' => false,
//             'message' => $message,
//             'data' => null,
//             'errors' => $errors,
//         ], $code);
//     }
    
//     protected function notFound(string $message = 'Resource not found'): JsonResponse
//     {
//         return $this->error($message, [], 404);
//     }

//     //comment
// }