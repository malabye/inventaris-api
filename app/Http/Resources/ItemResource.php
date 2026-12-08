<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'nama_barang' => $this->nama_barang,
            'kode_barang' => $this->kode_barang,
            'stok' => $this->stok,
            'harga' => $this->harga,

            'category' => new CategoryResource(
                $this->whenLoaded('category')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
