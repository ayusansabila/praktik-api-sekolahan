<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GuruController extends Controller
{
    private function success($data,$statusCode,$message='success')
    {
        return response()->json([
            'status'=>true,
            'message'=>$message,
            'data'=>$data,
            'status_code'=>$statusCode
        ],$statusCode);
    }

    private function failedResponse($message,$statusCode)
    {
        return response()->json([
            'status'=>false,
            'message'=>$message,
            'data'=>null,
            'status_code'=>$statusCode
        ],$statusCode);
    }

    public function index()
    {
        $guru = Guru::all();
        return $this->success($guru,200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'user_id'=>'required',
            'nip'=>'nullable|unique:guru',
            'nama'=>'required',
            'gender'=>'required',
            'email'=>'required|unique:guru'
        ]);

        if($validator->fails()){
            return $this->failedResponse($validator->errors(),422);
        }

        $guru = Guru::create($request->all());

        return $this->success($guru,201);
    }

    public function show(Guru $guru)
    {
        return $this->success($guru,200);
    }

    public function update(Request $request,Guru $guru)
    {
        $guru->update($request->all());

        return $this->success($guru,200,'Data guru berhasil diperbarui');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return $this->success(null,200,'Data guru berhasil dihapus');
    }
}