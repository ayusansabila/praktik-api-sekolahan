<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $currentUser = $request->user();
        $links = [];

        $links[] = [
            'rel' => 'self',
            'method' => 'GET',
            'href' => route('siswa.show', ['siswa' => $this->id])
        ];

        if ($currentUser && $currentUser->type === 'admin') {
            $links[] = [
                'rel' => 'update',
                'method' => 'PUT',
                'href' => route('siswa.update', ['siswa' => $this->id])
            ];
            $links[] = [
                'rel' => 'delete',
                'method' => 'DELETE',
                'href' => route('siswa.destroy', ['siswa' => $this->id])
            ];
        }

        return [
            'id' => $this->id,
            'nama_siswa' => $this->nama_siswa,
            'kelas_id' => $this->kelas_id,
            '_links' => $links
        ];
    }
}