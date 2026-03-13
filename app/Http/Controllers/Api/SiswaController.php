<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SiswaController extends Controller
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
        $siswa = Siswa::all();
        return $this->success($siswa,200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'nama'=>'required',
            'gender'=>'required',
            'email'=>'required|unique:siswa'
        ]);

        if($validator->fails()){
            return $this->failedResponse($validator->errors(),422);
        }

        $siswa = Siswa::create($request->all());

        return $this->success($siswa,201);
    }

    public function show(Siswa $siswa)
    {
        return $this->success($siswa,200);
    }

    public function update(Request $request,Siswa $siswa)
    {
        $siswa->update($request->all());

        return $this->success($siswa,200,'Data siswa berhasil diperbarui');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return $this->success(null,200,'Data siswa berhasil dihapus');
    }
}