<div class=" flex-1 flex justify-center items-center overflow-hidden text-white" wire:poll.30s>
    <flux:main class="bg-alice-blue w-full h-full">
        <div class=" grid w-full h-full max-h-full grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 p-4">

            {{-- BIG SECTION / VIDEO --}}
            <div class="bg-picton-blue lg:col-span-2 lg:row-span-6 md:col-span-2 md:row-span-3 bg- rounded-3xl flex items-center justify-center text-center p-4 overflow-hidden">
            @if ($isIstirahat)
                <video autoplay muted loop class="w-full h-full max-h-[600px] object-contain rounded-3xl">
                    <source src="{{ asset('storage/video/istirahat.mp4') }}" type="video/mp4">
                </video>
            @else
                <div class="bg-picton-blue relative w-full h-full max-h-[500px] flex flex-col items-center justify-end rounded-3xl overflow-hidden p-6">
                    {{-- Frame Foto Guru --}}
                    <div class="w-80 h-80 mb-4 rounded-full overflow-hidden shadow-lg bg-gray-200 flex items-center justify-center p-2">
                        <img src="{{ asset('storage/image/user.jpeg') }}" alt="Guru" class="w-full h-full object-cover scale-110">
                    </div>

                    {{-- Nama Guru + Lab --}}
                    <div class="text-center text-white">
                        <h2 class="text-xl mb-1 text-gray-400">Pengajar Saat Ini</h2>
                        <h1 class="text-2xl font-bold">Sultan</h1>
                        <p class="text-lg text-gray-300 mt-1">Lab 2</p>
                    </div>
                </div>
            @endif
            </div>

            {{-- 1ST SECTION: Pelajaran Selanjutnya --}}
            <div class="lg:col-span-2 lg:row-span-3 bg-picton-blue rounded-3xl flex flex-col justify-center items-center text-center p-6">
                @if ($pelajaranSelanjutnya)
                    <h2 class="text-xl font-semibold mb-2">Pelajaran Selanjutnya</h2>
                    <p class="text-3xl font-bold text-green-400">{{ $pelajaranSelanjutnya['mapel'] }}</p>
                    <p class="text-sm mt-1 text-gray-300">Jam: {{ $pelajaranSelanjutnya['jam'] }}</p>
                @else
                    <h2 class="text-xl font-semibold mb-2">Pelajaran Selanjutnya</h2>
                    <p class="text-gray-400 text-lg">Tidak ada pelajaran lagi hari ini 🎉</p>
                @endif
            </div>

            {{-- 2ND SECTION: Jadwal Hari Ini --}}
            <div class="lg:col-span-2 lg:row-span-3 bg-picton-blue rounded-3xl p-6 overflow-y-auto">
                <h2 class="text-xl font-bold mb-4 capitalize">Jadwal Hari {{ $hariIni }}</h2>

                <table class="w-full border border-gray-600 rounded-xl overflow-hidden">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="px-4 py-2 text-left">Jam</th>
                            <th class="px-4 py-2 text-left">Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-700">
                        @foreach ($mapelHariIni as $item)
                            @if (isset($item['istirahat']))
                                <tr class="bg-yellow-700/60">
                                    <td class="px-4 py-2">{{ $item['istirahat'] }}</td>
                                    <td class="px-4 py-2 font-semibold">ISTIRAHAT</td>
                                </tr>
                            @else
                                <tr>
                                    <td class="px-4 py-2">{{ $item['jam'] }}</td>
                                    <td class="px-4 py-2">{{ $item['mapel'] }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </flux:main>
</div>
