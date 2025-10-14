<?php

namespace App\Livewire;

use Livewire\Component;

class Jadwal extends Component
{
    public array $jadwal = [];

    public function mount()
    {
        $this->jadwal = [
            'senin' => [
                ['mapel' => 'BSD', 'jam' => '07:15 - 10:15'],
                ['istirahat' => '09:15 - 09:30'],
                ['mapel' => 'ING', 'jam' => '10:15 - 12:10'],
                ['mapel' => 'PBT', 'jam' => '13:00 - 15:00'],
            ],
            'selasa' => [
                ['mapel' => 'ING', 'jam' => '07:15 - 08:35'],
                ['mapel' => 'IND', 'jam' => '08:35 - 09:15'],
                ['istirahat' => '09:00 - 09:30'],
                ['mapel' => 'PPS', 'jam' => '09:30 - 10:50'],
                ['mapel' => 'PAI', 'jam' => '10:50 - 13:40'],
                ['mapel' => 'PFS', 'jam' => '13:40 - 15:00'],
            ],
            'rabu' => [
                ['mapel' => 'PPB', 'jam' => '07:15 - 10:50'],
                ['istirahat' => '09:00 - 09:30'],
                ['mapel' => 'PST', 'jam' => '10:50 - 11:30'],
                ['mapel' => 'MTK', 'jam' => '11:30 - 13:40'],
                ['mapel' => 'IND', 'jam' => '13:40 - 15:00'],
            ],
            'kamis' => [
                ['mapel' => 'PKK', 'jam' => '07:15 - 10:50'],
                ['istirahat' => '09:00 - 09:30'],
                ['mapel' => 'MTK', 'jam' => '10:50 - 11:30'],
                ['mapel' => 'PST', 'jam' => '11:30 - 12:10'],
                ['mapel' => 'PBT', 'jam' => '13:00 - 15:00'],
            ],
            'jumat' => [
                ['mapel' => 'PST', 'jam' => '07:15 - 08:35'],
                ['istirahat' => '09:15 - 09:30'],
                ['mapel' => 'PWB', 'jam' => '08:35 - 14:20'],
            ],
        ];
    }

    public function render()
    {
        $hariIni = strtolower(now()->timezone('Asia/Jakarta')->locale('id')->isoFormat('dddd'));
        $jamSekarang = now()->timezone('Asia/Jakarta')->format('H:i');
        $mapelHariIni = $this->jadwal[$hariIni] ?? [];

        $pelajaranSelanjutnya = null;
        $isIstirahat = false;

        foreach ($mapelHariIni as $item) {
            if (isset($item['istirahat'])) {
                [$start, $end] = explode(' - ', $item['istirahat']);
                if ($jamSekarang >= $start && $jamSekarang <= $end) {
                    $isIstirahat = true;
                    break;
                }
            } elseif (isset($item['jam'])) {
                [$mulai, $selesai] = explode(' - ', $item['jam']);
                if ($jamSekarang < $selesai) {
                    $pelajaranSelanjutnya = $item;
                    break;
                }
            }
        }

        return view('livewire.jadwal', [
            'hariIni' => $hariIni,
            'mapelHariIni' => $mapelHariIni,
            'pelajaranSelanjutnya' => $pelajaranSelanjutnya,
            'isIstirahat' => $isIstirahat,
        ]);
    }
}
