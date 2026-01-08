<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Create default response success
     *
     * @param array|null $data
     * @param string $message
     * @param int $code
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function ok($data = null, $message = 'success', $code = 200)
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * Create default response failed
     *
     * @param string|array $message
     * @param int $code
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function oops($message = '', $code = 400)
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
            'data' => null
        ], $code);
    }

    /**
     * Create default response invalid input
     *
     * @param array $errors
     * @param int $code
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function invalid($errors = [], $code = 422)
    {
        return response()->json([
            'code' => $code,
            'message' => 'Unprocessable Entities',
            'errors' => $errors,
        ], $code);
    }

    /**
     * Summary of okPaginate
     * @param mixed $result
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function okPaginate($result, Request $request)
    {
        //total
        $total_data = $result->count();
        //filter dan pagination
        $data = $result->simplePaginate($request->rows ?? 10)->appends($request->query());

        $returnData = array();
        foreach ($data as $value) {
            $returnData[] = $value;
        }

        return [
            'succes' => true,
            'code' => 200,
            'message' => 'success',
            'data' => $returnData,
            'pagination' => [
                'current_page' => (int) ($request->page ?? 1),
                'total_rows' => $total_data,
            ]
        ];
    }
}
