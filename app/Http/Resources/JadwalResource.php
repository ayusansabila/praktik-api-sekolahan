<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $currentUser = $request->user();
        $links = [];

        $links[] = [
            'rel' => 'self',
            'method' => 'GET',
            'href' => route('jadwal.show', ['jadwal' => $this->id])
        ];

        if ($currentUser && $currentUser->type === 'admin') {
            $links[] = [
                'rel' => 'update',
                'method' => 'PUT',
                'href' => route('jadwal.update', ['jadwal' => $this->id])
            ];
            $links[] = [
                'rel' => 'delete',
                'method' => 'DELETE',
                'href' => route('jadwal.destroy', ['jadwal' => $this->id])
            ];
        }

        return [
            'id' => $this->id,
            'kelas_id' => $this->kelas_id,
            'mapel_id' => $this->mapel_id,
            'guru_id' => $this->guru_id,
            'hari' => $this->hari,
            'jam_pelajaran' => $this->jam_pelajaran,
            '_links' => $links
        ];
    }
}