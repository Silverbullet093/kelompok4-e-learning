<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JadwalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'hari' => $this->hari,
            
            // PERBAIKAN: Tambahkan tanda tanya (?) dan nilai default (??)
            'kelas' => $this->kelas?->kd_kelas ?? 'Kelas Tidak Ditemukan',
            'dosen' => $this->dosen?->nama ?? 'Dosen Tidak Ditemukan',
            'matkul' => $this->matkul?->nm_matkul ?? 'Matkul Tidak Ditemukan',
            'sks' => $this->matkul?->sks ?? 0,
            
            'jam_masuk' => $this->jam_masuk,
            'jam_keluar' => $this->jam_keluar,
        ];
    }
}