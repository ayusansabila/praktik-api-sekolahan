<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MapelController extends Controller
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
        $mapel = Mapel::all();
        return $this->success($mapel,200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'kode_mapel'=>'required|unique:mapel',
            'nama_mapel'=>'required'
        ]);

        if($validator->fails()){
            return $this->failedResponse($validator->errors(),422);
        }

        $mapel = Mapel::create($request->all());

        return $this->success($mapel,201);
    }

    public function show(Mapel $mapel)
    {
        return $this->success($mapel,200);
    }

    public function update(Request $request,Mapel $mapel)
    {
        $mapel->update($request->all());

        return $this->success($mapel,200,'Mapel berhasil diperbarui');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();

        return $this->success(null,200,'Mapel berhasil dihapus');
    }
}