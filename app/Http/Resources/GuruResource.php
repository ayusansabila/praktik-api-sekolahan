<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuruResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $currentUser = $request->user();
        $links = [];

        $links[] = [
            'rel' => 'self',
            'method' => 'GET',
            'href' => route('guru.show', ['guru' => $this->id])
        ];

        if ($currentUser && $currentUser->type === 'admin') {
            $links[] = [
                'rel' => 'update',
                'method' => 'PUT',
                'href' => route('guru.update', ['guru' => $this->id])
            ];
            $links[] = [
                'rel' => 'delete',
                'method' => 'DELETE',
                'href' => route('guru.destroy', ['guru' => $this->id])
            ];
        }

        return [
            'id' => $this->id,
            'nama_guru' => $this->nama_guru,
            '_links' => $links
        ];
    }
}