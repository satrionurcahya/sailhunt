<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;

class DownloadController extends Controller
{
    /**
     * URL folder Google Drive sumber materi.
     */
    private $materialsUrl =
        'https://drive.google.com/drive/folders/1UBg9EhU_bgo2THztAnYfTby5IC2FmpUG?usp=sharing';


    /**
     * Dokumen yang diperbolehkan untuk diunduh.
     *
     * Dokumen yang tidak tercantum dalam daftar ini
     * tidak dapat diakses melalui route download.show.
     */
    private $documents = [

        // -----------------------------------------------------
        // DOKUMEN PUBLIK
        // -----------------------------------------------------

        'juklak-juknis' => [
            'title'       => 'Juklak & Juknis',
            'category'    => 'Dokumen Publik',
            'description' => 'Petunjuk Pelaksanaan dan Petunjuk Teknis Sail & Hunt Chapter I.',
            'file_name'   => 'juklak-juknis.pdf',
            'drive_id'    => '1jBa4JUwByyvwTaAfZauv49VseKVOGxC-',
            'icon'        => 'fa-book',
        ],


        // -----------------------------------------------------
        // DOKUMEN PESERTA
        // -----------------------------------------------------

        'kartu-pp' => [
            'title'       => 'Kartu PP (Pertolongan Pertama)',
            'category'    => 'Dokumen Peserta',
            'description' => 'Kartu peserta untuk lomba Pertolongan Pertama. Wajib dicetak dan dibawa saat lomba.',
            'file_name'   => 'kartu-pp.pdf',
            'drive_id'    => '1Yk33NUBRP3BES2p9aJ73iK7Zlux8jsvL',
            'icon'        => 'fa-id-card',
        ],


        'kartu-pk' => [
            'title'       => 'Catatan PK',
            'category'    => 'Dokumen Peserta',
            'description' => 'Dokumen untuk cabang Perawatan Keluarga (PK).',
            'file_name'   => 'kartu-pk.pdf',
            'drive_id'    => '1CnCAkZo5W0E4MEb98bXDAfPZSGPB7kTy',
            'icon'        => 'fa-id-card',
        ],

    ];


    /**
     * Cache key versi baru.
     *
     * Penggantian nama key memastikan daftar dokumen lama
     * yang tersimpan di cache tidak digunakan lagi.
     */
    private $cacheKey = 'download_documents_v2';


    /**
     * Menampilkan halaman daftar dokumen.
     */
    public function index()
    {
        $documents = Cache::remember(
            $this->cacheKey,
            3600,
            function () {
                return $this->documents;
            }
        );

        return view('download.index', [
            'documents'   => $documents,
            'materialsUrl' => $this->materialsUrl,
        ]);
    }


    /**
     * Menampilkan halaman detail dan preview dokumen.
     */
    public function show($slug)
    {
        $documents = Cache::remember(
            $this->cacheKey,
            3600,
            function () {
                return $this->documents;
            }
        );

        // Dokumen di luar daftar yang diperbolehkan
        // tidak dapat diakses.
        if (!isset($documents[$slug])) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        $doc = $documents[$slug];

        $doc['slug'] = $slug;

        $doc['download_url'] =
            'https://drive.google.com/uc?export=download&id=' .
            $doc['drive_id'];

        $doc['view_url'] =
            'https://drive.google.com/file/d/' .
            $doc['drive_id'] .
            '/preview';

        return view('download.show', [
            'doc' => $doc,
        ]);
    }


    /**
     * Membersihkan cache dokumen.
     */
    public function clearCache()
    {
        Cache::forget('download_documents');

        Cache::forget($this->cacheKey);

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Cache dokumen berhasil dibersihkan.',
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Cache dokumen berhasil dibersihkan.');
    }
}
