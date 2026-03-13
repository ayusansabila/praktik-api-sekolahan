<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KelasResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $currentUser = $request->user();
        $links = [];

        $links[] = [
            'rel' => 'self',
            'method' => 'GET',
            'href' => route('kelas.show', ['kela' => $this->id])
        ];

        if ($currentUser && $currentUser->type === 'admin') {
            $links[] = [
                'rel' => 'update',
                'method' => 'PUT',
                'href' => route('kelas.update', ['kela' => $this->id])
            ];
            $links[] = [
                'rel' => 'delete',
                'method' => 'DELETE',
                'href' => route('kelas.destroy', ['kela' => $this->id])
            ];
        }

        return [
            'id' => $this->id,
            'nama_kelas' => $this->nama_kelas,
            '_links' => $links
        ];
    }
}