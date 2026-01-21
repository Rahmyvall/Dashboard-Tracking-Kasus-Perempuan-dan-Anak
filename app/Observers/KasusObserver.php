<?php 

namespace App\Observers;

use App\Models\Kasus;
use App\Models\TimelineKasus;

class KasusObserver
{
    /**
     * Event setelah data kasus dibuat
     */
    public function created(Kasus $kasus)
    {
        TimelineKasus::create([
            'kasus_id'  => $kasus->id,
            'status_id' => $kasus->status_id,
            'keterangan'=> 'Kasus baru dibuat',
            'tanggal'   => now(),
            'user_id'   => $kasus->created_by
        ]);
    }
}