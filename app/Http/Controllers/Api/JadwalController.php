<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JadwalController extends Controller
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
        $jadwal = Jadwal::all();
        return $this->success($jadwal,200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'kelas_id'=>'required',
            'mapel_id'=>'required',
            'guru_id'=>'required',
            'hari'=>'required',
            'jam_pelajaran'=>'required'
        ]);

        if($validator->fails()){
            return $this->failedResponse($validator->errors(),422);
        }

        $jadwal = Jadwal::create($request->all());

        return $this->success($jadwal,201);
    }

    public function show(Jadwal $jadwal)
    {
        return $this->success($jadwal,200);
    }

    public function update(Request $request,Jadwal $jadwal)
    {
        $jadwal->update($request->all());

        return $this->success($jadwal,200,'Jadwal berhasil diperbarui');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return $this->success(null,200,'Jadwal berhasil dihapus');
    }
}