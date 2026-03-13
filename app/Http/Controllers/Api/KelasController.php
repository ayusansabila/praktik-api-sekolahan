<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KelasController extends Controller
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
        $kelas = Kelas::all();
        return $this->success($kelas,200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'kode_kelas'=>'required|unique:kelas',
            'nama_kelas'=>'required'
        ]);

        if($validator->fails()){
            return $this->failedResponse($validator->errors(),422);
        }

        $kelas = Kelas::create($request->all());

        return $this->success($kelas,201);
    }

    public function show(Kelas $kelas)
    {
        return $this->success($kelas,200);
    }

    public function update(Request $request,Kelas $kelas)
    {
        $kelas->update($request->all());

        return $this->success($kelas,200,'Kelas berhasil diperbarui');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();

        return $this->success(null,200,'Kelas berhasil dihapus');
    }
}