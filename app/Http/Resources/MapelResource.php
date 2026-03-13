<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MapelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $currentUser = $request->user();
        $links = [];

        $links[] = [
            'rel' => 'self',
            'method' => 'GET',
            'href' => route('mapel.show', ['mapel' => $this->id])
        ];

        if ($currentUser && $currentUser->type === 'admin') {
            $links[] = [
                'rel' => 'update',
                'method' => 'PUT',
                'href' => route('mapel.update', ['mapel' => $this->id])
            ];
            $links[] = [
                'rel' => 'delete',
                'method' => 'DELETE',
                'href' => route('mapel.destroy', ['mapel' => $this->id])
            ];
        }

        return [
            'id' => $this->id,
            'nama_mapel' => $this->nama_mapel,
            '_links' => $links
        ];
    }
}