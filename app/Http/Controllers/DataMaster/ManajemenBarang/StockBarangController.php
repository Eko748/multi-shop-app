<?php

namespace App\Http\Controllers\DataMaster\ManajemenBarang;

use App\Enums\StatusStockBarang;
use App\Helpers\AssetGenerate;
use App\Helpers\KasJenisBarangGenerate;
use App\Helpers\LogAktivitasGenerate;
use App\Helpers\PinCheck;
use App\Helpers\RupiahGenerate;
use App\Helpers\TextGenerate;
use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kas;
use App\Models\LevelHarga;
use App\Models\PembelianBarangDetail;
use App\Models\Piutang;
use App\Models\StockBarang;
use App\Models\StockBarangBatch;
use App\Models\StockBarangBermasalah;
use App\Models\Toko;
use App\Services\KasService;
use App\Services\StockBulananService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StockBarangController extends Controller
{
    use ApiResponse;

    private array $menu = [];

    public function __construct()
    {
        $this->menu;
        $this->title = [
            'Stok Barang',
        ];
    }

    public function index()
    {
        $menu = [$this->title[0], $this->label[0]];

        return view('master.stockbarang.index', compact('menu'));
    }

    public function getSummary(Request $request)
    {
        try {
            $tokoId = $request->input('toko_id');
            $search = trim($request->input('search', ''));

            // Gunakan Model StockBarangBatch dengan relasi yang dibutuhkan
            $query = StockBarangBatch::query()
                ->with(['stockBarang.barang.jenis'])
                ->where('qty_sisa', '>', 0)
                ->whereHas('stockBarang', function ($q) {
                    $q->whereNull('deleted_at');
                })
                ->whereHas('stockBarang.barang', function ($q) {
                    $q->whereNull('deleted_at');
                });

            // Filter Toko jika dipilih
            if (!empty($tokoId)) {
                $query->where('toko_id', $tokoId);
            }

            // Filter Pencarian Nama Barang
            if (!empty($search)) {
                $query->whereHas('stockBarang.barang', function ($q) use ($search) {
                    $q->where('nama', 'LIKE', "%{$search}%");
                });
            }

            // Ambil semua data batch yang lolos filter untuk dikelompokkan
            $batches = $query->get();

            // Kelompokkan berdasarkan jenis barang menggunakan collection PHP
            $perJenis = $batches->groupBy(function ($batch) {
                return optional($batch->stockBarang->barang->jenis)->id ?? 0;
            })->map(function ($group) {
                $firstItem = $group->first();
                $jenisBarang = optional(optional($firstItem->stockBarang)->barang)->jenis;

                $totalQty = $group->sum('qty_sisa');
                $totalHpp = $group->sum(function ($item) {
                    return $item->qty_sisa * $item->harga_beli;
                });

                return [
                    'jenis_barang_id' => $jenisBarang->id ?? 0,
                    'nama_jenis' => $jenisBarang->nama_jenis_barang ?? 'Lain-lain / Tanpa Jenis',
                    'qty' => number_format($totalQty, 0, ',', '.'),
                    'total_hpp' => RupiahGenerate::build($totalHpp),
                    'raw_qty' => $totalQty,
                    'raw_hpp' => $totalHpp,
                ];
            })->sortByDesc('raw_hpp')->values();

            // Hitung Grand Total dari hasil group
            $totalQty = (int) $perJenis->sum('raw_qty');
            $totalNilaiHpp = (float) $perJenis->sum('raw_hpp');

            return response()->json([
                'status_code' => 200,
                'errors' => false,
                'data' => [
                    'total_qty' => number_format($totalQty, 0, ',', '.'),
                    'total_hpp' => RupiahGenerate::build($totalNilaiHpp),
                    'raw_qty' => $totalQty,
                    'raw_hpp' => $totalNilaiHpp,
                    'per_jenis' => $perJenis,
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status_code' => 500,
                'errors' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function get(Request $request)
    {
        try {
            $orderBy = $request->input('ascending', 0) ? 'asc' : 'desc';
            $limit = $request->has('limit') && (int) $request->limit <= 300 ? (int) $request->limit : 30;

            $query = StockBarang::query();

            // 1. Filter Toko
            if (! empty($request['toko_id'])) {
                $query->whereHas('tokoGroup.toko', function ($q) use ($request) {
                    $q->where('toko.id', $request['toko_id']);
                });
            }

            // 2. Filter Search Nama Barang
            if (! empty($request['search'])) {
                $searchTerm = trim($request['search']);
                $query->whereHas('barang', function ($subquery) use ($searchTerm) {
                    $subquery->where('nama', 'LIKE', "%{$searchTerm}%");
                });
            }

            // 3. Filter Tanggal
            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereBetween('created_at', [
                    $request->input('start_date'),
                    $request->input('end_date'),
                ]);
            }

            // 4. Eager Loading Batch Aktif (Tanpa withSum yang bikin lambat)
            $query->with([
                'barang:id,nama,barcode',
                'tokoGroup:id,nama',
                'stockBarangBatch' => function ($q) {
                    $q->where('qty_sisa', '>', 0)
                        ->whereHas('toko', fn($t) => $t->whereNull('deleted_at'))
                        ->orderBy('created_at', 'desc');
                },
            ])
                ->orderBy('id', $orderBy); // Fast Index Sorting

            // Paginate dulu (hanya mengambil 10/30 record saja)
            $data = $query->paginate($limit);

            if ($data->isEmpty()) {
                return response()->json([
                    'status_code' => 400,
                    'errors' => true,
                    'message' => 'Tidak ada data',
                ], 400);
            }

            $levelNames = LevelHarga::orderBy('id', 'asc')
                ->pluck('nama_level_harga')
                ->toArray();

            // 5. Hitung total stok HANYA untuk 10-30 item yang tampil di page ini
            $mappedData = collect($data->items())->map(function ($item) use ($levelNames) {
                $barang = $item->barang;
                $tokoGroup = $item->tokoGroup;

                $latestBatch = $item->stockBarangBatch->first();
                $hppBaruNumeric = $latestBatch ? (int) $latestBatch->hpp_baru : (int) $item->hpp_baru;

                $decoded = is_string($item->level_harga) ? json_decode($item->level_harga, true) : $item->level_harga;
                $decoded = is_array($decoded) ? $decoded : [];

                $level_harga = [];
                $warning = false;

                foreach ($decoded as $index => $harga) {
                    $numeric = preg_replace('/[^0-9]/', '', (string) $harga);
                    $numeric = $numeric !== '' ? (int) $numeric : 0;

                    if ($numeric < $hppBaruNumeric) {
                        $warning = true;
                    }

                    $level_name = $levelNames[$index] ?? 'Level ' . ($index + 1);
                    $level_harga[$level_name] = RupiahGenerate::build($numeric);
                }

                // Hitung sum stok batch secara memori (Hanya memproses 10 item, super cepat < 10ms)
                $totalStockBatch = (int) $item->stockBarangBatch->sum('qty_sisa');

                return [
                    'id' => $item->id,
                    'id_barang' => $barang->id ?? null,
                    'nama_barang' => trim((string) preg_replace('/\s+/', ' ', $barang->nama ?? '')),
                    'barcode' => $barang->barcode ?? null,
                    'toko_group_id' => $tokoGroup->id ?? null,
                    'nama_toko_group' => $tokoGroup->nama ?? null,
                    'hpp_baru' => RupiahGenerate::build($hppBaruNumeric),
                    'real_hpp' => $hppBaruNumeric,
                    'stock' => $totalStockBatch,
                    'level_harga' => $level_harga,
                    'warning' => $warning,
                ];
            });

            return response()->json([
                'data' => $mappedData,
                'status_code' => 200,
                'errors' => false,
                'message' => 'Sukses',
                'pagination' => [
                    'total' => $data->total(),
                    'per_page' => $data->perPage(),
                    'current_page' => $data->currentPage(),
                    'total_pages' => $data->lastPage(),
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status_code' => 500,
                'errors' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function refreshStock(Request $request, StockBulananService $stockBulananService)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer',
                'id_barang' => 'required|integer',
                'user_id' => 'required|integer|exists:users,id',
                'pin' => 'required|integer',
                'toko_id' => 'required|integer|exists:toko,id',
                'message' => 'required|string',
            ]);

            $pinCheck = PinCheck::validate($validated['toko_id'], $validated['pin']);

            if (! $pinCheck['status']) {
                return $this->error(403, $pinCheck['message']);
            }

            DB::beginTransaction();

            $stok = StockBarang::with('barang')->lockForUpdate()->find($request->id);
            if (! $stok) {
                return $this->error(404, 'Data stok tidak ditemukan.');
            }

            // Validasi kecocokan barang jika diperlukan
            if ($stok->barang_id != $validated['id_barang']) {
                throw new \Exception('Data barang tidak sesuai dengan stok yang dipilih.');
            }

            $jenisBarangId = $stok->barang->jenis_barang_id ?? null;
            if (! $jenisBarangId) {
                throw new \Exception('Jenis barang tidak ditemukan pada data stok ini.');
            }

            $oldStock = $stok->stok;
            $totalHargaBeli = 0; // 🔑 total nilai kerugian HPP (stok mati)
            $totalQtyDikosongkan = 0;
            $fTanggal = now();

            // Ambil semua batch milik toko yang dipilih
            $batches = StockBarangBatch::where('stock_barang_id', $stok->id)
                ->where('toko_id', $validated['toko_id'])
                ->lockForUpdate()
                ->get();

            foreach ($batches as $batch) {
                if ($batch->qty_sisa <= 0) {
                    continue;
                }

                $qtyDikosongkan = $batch->qty_sisa;
                $totalQtyDikosongkan += $qtyDikosongkan;

                // hitung HPP batch & nilai aset
                $batchHargaBeli = $qtyDikosongkan * ($batch->harga_beli ?? 0);
                $totalHargaBeli += $batchHargaBeli;

                // Catat stok bermasalah PER BATCH (Status: mati)
                StockBarangBermasalah::create([
                    'stock_barang_batch_id' => $batch->id,
                    'status' => 'mati',
                    'toko_id' => $validated['toko_id'],
                    'qty' => $qtyDikosongkan,
                    'created_at' => $fTanggal,
                    'updated_at' => $fTanggal,
                ]);

                // 🔴 INTEGRASI STOCK BULANAN SERVICE (STOK KELUAR / OUT)
                $stockBulananService->tambahStokKeluar(
                    tokoId: $validated['toko_id'],
                    jenisBarangId: $jenisBarangId,
                    qty: $qtyDikosongkan,
                    nilaiAset: $batchHargaBeli,
                    tanggal: $fTanggal->toDateString()
                );

                // Kosongkan batch
                $batch->qty_sisa = 0;
                $batch->save();
            }

            // Kurangi stok utama sesuai qty milik toko ini yang dikosongkan
            $stok->stok = max(0, $stok->stok - $totalQtyDikosongkan);
            $stok->save();

            /* ============================
        | LABA RUGI / BEBAN TOKO SENDIRI (STOK MATI)
        ============================ */
            // Berlaku untuk SEMUA toko (Mitra maupun Non-Mitra) karena statusnya 'mati' (Bukan Piutang)
            if ($totalHargaBeli > 0) {
                KasService::updateLabaRugi(
                    tokoId: $validated['toko_id'],
                    tahun: $fTanggal->year,
                    bulan: $fTanggal->month,
                    tipe: 'out',
                    nominal: $totalHargaBeli
                );
            }

            // Log aktivitas utama (Kosongkan Stok)
            LogAktivitasGenerate::store(
                logName: $this->title[0] ?? 'Stok Barang',
                subjectType: StockBarang::class,
                subjectId: $stok->id,
                event: 'Kosongkan Stok',
                properties: [
                    'old' => ['stok' => $oldStock],
                    'new' => ['stok' => 0],
                ],
                description: "Stok barang ID {$validated['id_barang']} dikosongkan.",
                userId: $validated['user_id'],
                message: $validated['message']
            );

            DB::commit();

            return $this->success(null, 200, 'Stok berhasil dikosongkan.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return $this->error(500, $e->getMessage());
        }
    }

    public function updateHpp(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'id_barang' => 'required|integer',
            'hpp' => 'required|numeric|min:0',
            'pin' => 'required',
            'toko_id' => 'required|integer',
            'user_id' => 'required|integer',
            'message' => 'nullable|string',
        ]);

        $toko = Toko::find($request->toko_id);

        if (! $toko) {
            return $this->error(404, 'Data toko tidak ditemukan.');
        }

        if ((int) $toko->pin !== (int) $request->pin) {
            return $this->error(403, 'PIN yang Anda masukkan salah.');
        }

        DB::beginTransaction();

        try {

            $stok = StockBarang::lockForUpdate()->find($request->id);

            if (! $stok) {
                return $this->error(404, 'Data stok tidak ditemukan.');
            }

            $oldHpp = $stok->hpp_baru;
            $newHpp = (float) $request->hpp;

            // =========================
            // UPDATE STOCK BARANG
            // =========================
            $stok->update([
                'hpp_awal' => $oldHpp,
                'hpp_baru' => $newHpp,
            ]);

            /**
             * =========================
             * UPDATE BATCH TERAKHIR
             * =========================
             * Batch terakhir mengikuti HPP manual
             * supaya batch berikutnya nanti tetap nyambung:
             *
             * batch baru => hpp_awal = batch terakhir.hpp_baru
             */
            $lastBatch = StockBarangBatch::where('stock_barang_id', $stok->id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if ($lastBatch) {
                $lastBatch->update([
                    'hpp_baru' => $newHpp,
                ]);
            }

            // =========================
            // LOG
            // =========================
            LogAktivitasGenerate::store(
                logName: $this->title[0] ?? 'Stok Barang',
                subjectType: StockBarang::class,
                subjectId: $stok->id,
                event: 'Update HPP Manual',
                properties: [
                    'changes' => [
                        'old' => [
                            'hpp_baru' => $oldHpp,
                        ],
                        'new' => [
                            'hpp_baru' => $newHpp,
                        ],
                    ],
                ],
                description: "HPP barang ID {$request->id_barang} diubah manual dari {$oldHpp} menjadi {$newHpp}",
                userId: $request->user_id,
                message: $request->message ?? '(Sistem) Update HPP manual.'
            );

            DB::commit();

            return $this->success(
                null,
                200,
                'HPP berhasil diperbarui.'
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            return $this->error(500, $e->getMessage());
        }
    }

    public function updateStock(Request $request, StockBulananService $stockBulananService)
    {
        $request->validate([
            'toko_id' => 'required|integer|exists:toko,id',
            'user_id' => 'required|integer|exists:users,id',
            'message' => 'nullable|string',
            'reductions' => 'required|array|min:1',
            'reductions.*.stock_barang_batch_id' => 'required|integer|exists:stock_barang_batch,id',
            'reductions.*.qty' => 'required|integer|min:1',
            'reductions.*.status' => ['required', Rule::in(StatusStockBarang::values())],
        ]);

        DB::beginTransaction();

        try {
            $userId = $request->user_id;
            $tokoId = $request->toko_id;
            $message = $request->message ?? '(Sistem) Stok barang dikurangi.';

            // Cek status mitra toko
            $toko = Toko::findOrFail($tokoId);
            $isMitra = (bool) $toko->mitra;

            $stokPengurangan = [];
            $fTanggal = now();

            $bebanPerJenisBarang = []; // Akumulasi beban/kerugian (mati/rusak) per jenis barang untuk toko sendiri
            $piutangDataList = [];     // Akumulasi piutang (khusus Toko Mitra + status hilang)

            foreach ($request->reductions as $reduction) {
                $batch = StockBarangBatch::where('toko_id', $tokoId)
                    ->lockForUpdate()
                    ->find($reduction['stock_barang_batch_id']);

                if (! $batch) {
                    throw new \Exception("Batch ID {$reduction['stock_barang_batch_id']} tidak ditemukan untuk toko ini.");
                }

                if ($batch->qty_sisa <= 0) {
                    continue;
                }

                $qtyKurangi = min($reduction['qty'], $batch->qty_sisa);
                if ($qtyKurangi <= 0) {
                    continue;
                }

                $qtyOld = $batch->qty_sisa;
                $nilaiAsetBatch = $batch->harga_beli * $qtyKurangi;

                // Kurangi batch
                $batch->qty_sisa -= $qtyKurangi;
                $batch->save();

                // Kumpulkan total per stok utama
                $stokPengurangan[$batch->stock_barang_id] =
                    ($stokPengurangan[$batch->stock_barang_id] ?? 0) + $qtyKurangi;

                // Buat record stok bermasalah
                $bermasalah = StockBarangBermasalah::create([
                    'stock_barang_batch_id' => $batch->id,
                    'status' => $reduction['status'],
                    'qty' => $qtyKurangi,
                    'toko_id' => $tokoId,
                    'created_at' => $fTanggal,
                    'updated_at' => $fTanggal,
                ]);

                // Ambil relasi StockBarang -> Barang untuk mendapatkan jenis_barang_id
                $stok = StockBarang::with('barang')->find($batch->stock_barang_id);
                $jenisBarangId = $stok && $stok->barang ? $stok->barang->jenis_barang_id : null;

                if ($jenisBarangId) {
                    // 🔴 INTEGRASI STOCK BULANAN SERVICE (STOK KELUAR / OUT)
                    $stockBulananService->tambahStokKeluar(
                        tokoId: $tokoId,
                        jenisBarangId: $jenisBarangId,
                        qty: $qtyKurangi,
                        nilaiAset: $nilaiAsetBatch,
                        tanggal: $fTanggal->toDateString()
                    );
                }

                // 🔑 PEMISAHAN AKUNTANSI YANG TEGAS
                // Piutang HANYA untuk Toko Mitra DAN statusnya 'hilang'
                if ($isMitra && $reduction['status'] === 'hilang') {
                    $piutangDataList[] = [
                        'jenis_barang_id' => $jenisBarangId,
                        'nominal' => $nilaiAsetBatch,
                        'sumber_id' => $bermasalah->id,
                    ];
                } else {
                    // Stok mati, rusak, atau status apa pun di toko non-mitra -> Masuk ke beban toko sendiri
                    if ($jenisBarangId) {
                        $bebanPerJenisBarang[$jenisBarangId] = ($bebanPerJenisBarang[$jenisBarangId] ?? 0) + $nilaiAsetBatch;
                    }
                }

                $namaBarang = $stok?->barang?->nama_barang ?? '-';

                LogAktivitasGenerate::store(
                    logName: $this->title[0] ?? 'Stok Barang',
                    subjectType: StockBarang::class,
                    subjectId: $stok?->id,
                    event: 'Pengurangan Stok ' . ucfirst(strtolower($reduction['status'])),
                    properties: [
                        'changes' => [
                            'old' => ['qty_sisa' => $qtyOld],
                            'new' => ['qty_sisa' => $batch->qty_sisa],
                        ],
                    ],
                    description: "Stok barang {$namaBarang} (Batch ID {$batch->id}) dikurangi {$qtyKurangi}.",
                    userId: $userId,
                    message: $message
                );
            }

            /* ============================
        | UPDATE STOK UTAMA
        ============================ */
            foreach ($stokPengurangan as $stockBarangId => $qtyTotal) {
                $stok = StockBarang::lockForUpdate()->find($stockBarangId);
                if (! $stok) {
                    throw new \Exception("Stok barang ID {$stockBarangId} tidak ditemukan.");
                }

                if ($qtyTotal > $stok->stok) {
                    throw new \Exception("Pengurangan melebihi stok tersedia (Stock ID {$stockBarangId}).");
                }

                $stok->stok -= $qtyTotal;
                $stok->save();
            }

            /* ============================
        | 1. UPDATE LABA RUGI / BEBAN TOKO SENDIRI (MATI / RUSAK)
        ============================ */
            foreach ($bebanPerJenisBarang as $jenisBarangId => $nominalBeban) {
                if ($nominalBeban <= 0) continue;

                // Pastikan terikat ke toko dan jenis barang milik toko tersebut (bukan pusat)
                KasService::updateLabaRugi(
                    tokoId: $tokoId,
                    tahun: $fTanggal->year,
                    bulan: $fTanggal->month,
                    tipe: 'out',
                    nominal: $nominalBeban
                );
            }

            /* ============================
        | 2. PENCATATAN PIUTANG (KHUSUS MITRA + HILANG)
        ============================ */
            foreach ($piutangDataList as $pData) {
                if (!$pData['jenis_barang_id']) continue;

                $kas = Kas::where('toko_id', $tokoId)
                    ->where('jenis_barang_id', $pData['jenis_barang_id'])
                    ->first();

                if (! $kas) {
                    throw new \Exception("Data Kas untuk toko ID {$tokoId} dan jenis barang ID {$pData['jenis_barang_id']} tidak ditemukan.");
                }

                $piutang = Piutang::create([
                    'kas_id' => $kas->id,
                    'toko_id' => $tokoId,
                    'piutang_tipe_id' => $request->piutang_tipe_id ?? 4,
                    'keterangan' => 'Pengurangan Stok Barang Hilang Mitra',
                    'nominal' => $pData['nominal'],
                    'sisa' => $pData['nominal'],
                    'status' => false,
                    'jangka' => $request->jangka ?? 'pendek',
                    'tanggal' => $fTanggal->toDateString(),
                    'created_by' => $userId,
                    'sumber_type' => StockBarangBermasalah::class,
                    'sumber_id' => $pData['sumber_id'],
                ]);

                $nominalFormatted = RupiahGenerate::build($pData['nominal']);
                $kasLabel = KasJenisBarangGenerate::labelForKas($piutang);

                LogAktivitasGenerate::store(
                    logName: 'Piutang',
                    subjectType: Piutang::class,
                    subjectId: $piutang->id,
                    event: 'Tambah Data',
                    properties: [
                        'changes' => [
                            'new' => [
                                'nominal' => $piutang->nominal,
                                'tanggal' => $piutang->tanggal,
                                'kas' => $kasLabel,
                            ],
                        ],
                    ],
                    description: "Piutang ditambahkan pada {$kasLabel} senilai Rp {$nominalFormatted} (ID {$piutang->id})",
                    userId: $userId,
                    message: '(Sistem) Piutang otomatis dari stok hilang mitra.'
                );

                KasService::neutralIN(
                    toko_id: $tokoId,
                    jenis_barang_id: $pData['jenis_barang_id'],
                    tipe_kas: $kas->tipe_kas,
                    total_nominal: $pData['nominal'],
                    item: 'piutang',
                    kategori: 'Piutang',
                    keterangan: $piutang->piutangTipe->tipe ?? 'Stok Barang Bermasalah',
                    sumber: $piutang,
                    tanggal: $fTanggal->toDateString()
                );
            }

            DB::commit();

            return $this->success(null, 200, 'Stok berhasil dikurangi.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return $this->error(500, $e->getMessage());
        }
    }

    public function getItem($id_barang)
    {
        $item = StockBarang::where('id_barang', $id_barang)->first();

        if ($item) {
            return response()->json([
                'nama_barang' => $item->nama_barang,
            ]);
        } else {
            return response()->json(['error' => 'Item not found'], 404);
        }
    }

    public function getDetail(Request $request)
    {
        $stockBarang = StockBarang::where('barang_id', $request->barang_id)->first();
        $stockUtama = $stockBarang->stok ?? 0;

        // ================================
        // HITUNG HPP BARU
        // ================================
        $detail = PembelianBarangDetail::where('barang_id', $request->barang_id)->get();
        $totalHargaSuccess = $detail->sum('subtotal');
        $totalQtySuccess = $detail->sum('qty');
        $hppBaru = $totalQtySuccess > 0
            ? round($totalHargaSuccess / $totalQtySuccess, 2)
            : 0.00;

        // ================================
        // LEVEL HARGA (ARRAY NUMERIC)
        // ================================
        $level_harga = [];

        if ($stockBarang && $stockBarang->level_harga) {

            $raw = $stockBarang->level_harga;

            if (is_array($raw)) {
                $level_harga = array_values(array_map('intval', $raw));
            } elseif (is_string($raw)) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $level_harga = array_values(array_map('intval', $decoded));
                }
            }
        }

        // ================================
        // MASTER LEVEL HARGA
        // ================================
        $levelHargaMaster = LevelHarga::orderBy('id', 'asc')->get();

        // ================================
        // GABUNG → KEY VALUE
        // ================================
        $levelHargaKeyValue = [];

        foreach ($levelHargaMaster as $index => $lv) {
            if (isset($level_harga[$index])) {
                $levelHargaKeyValue[$lv->nama_level_harga] = $level_harga[$index];
            }
        }

        $tokoList = Toko::all()
            ->sortByDesc(fn($tk) => $tk->id == $request->toko_id ? 1 : 0);

        // ===============================
        // 🔥 Ambil stock per toko
        // ===============================
        $stockGrouped = StockBarangBatch::selectRaw('toko_id, SUM(qty_sisa) as total_stock')
            ->whereHas('stockBarang', function ($q) use ($stockBarang) {
                $q->where('barang_id', $stockBarang->barang_id);
            })
            ->groupBy('toko_id')
            ->pluck('total_stock', 'toko_id');

        $dataPerToko = $tokoList->map(function ($tk) use ($stockGrouped, $levelHargaMaster) {

            $stock = $stockGrouped[$tk->id] ?? 0;

            // Decode level harga toko (aman)
            $raw = $tk->level_harga;
            $array = json_decode($raw, true);

            if (! is_array($array)) {
                if (is_string($raw) && str_contains($raw, ',')) {
                    $array = array_map('intval', explode(',', $raw));
                } elseif (is_numeric($raw)) {
                    $array = [(int) $raw];
                } else {
                    $array = [];
                }
            }

            $output = [];

            foreach ($array as $id) {

                $namaLevel = $levelHargaMaster
                    ->firstWhere('id', $id)
                    ->nama_level_harga ?? 'N/A';

                $harga = $hargaMapping[$id] ?? null;

                if ($harga !== null) {
                    $formatted = 'Rp ' . number_format($harga, 0, ',', '.');
                    $output[] = "{$namaLevel} ({$formatted})";
                }
            }

            return [
                'nama_toko' => $tk->nama,
                'stock' => $stock,
                'level_harga' => implode(', ', $output),
            ];
        });

        // ================================
        // RESPONSE
        // ================================
        $data = [
            'id' => $stockBarang->id,
            'stock' => $stockUtama,
            'hpp_awal' => $stockBarang ? (float) $stockBarang->hpp_baru : 0.00,
            'hpp_baru' => $hppBaru,
            'total_harga_success' => $totalHargaSuccess,
            'total_qty_success' => $totalQtySuccess,
            'level_harga' => $levelHargaKeyValue, // ✅ KEY VALUE
            'per_toko' => $dataPerToko,
        ];

        return $this->success($data, 200, 'Data berhasil diambil!');
    }

    public function getLevelHarga(Request $request)
    {
        $stockBarang = StockBarang::with('stockBarangBatch')->where('barang_id', $request->barang_id)->first();
        $stockUtama = $stockBarang->stok ?? 0;

        // ================================
        // AMBIL HPP AWAL & BARU DARI BATCH
        // ================================
        $batches = $stockBarang ? $stockBarang->stockBarangBatch : collect();

        $latestBatch = $batches->sortByDesc('created_at')->first();
        $oldestBatch = $batches->sortBy('created_at')->first();

        $hppBaru = $latestBatch ? (float) $latestBatch->hpp_baru : ($stockBarang->hpp_baru ?? 0.00);
        $hppAwal = $oldestBatch ? (float) $oldestBatch->hpp_baru : $hppBaru;

        $detail = PembelianBarangDetail::where('barang_id', $request->barang_id)->get();
        $totalHargaSuccess = $detail->sum('subtotal');
        $totalQtySuccess = $detail->sum('qty');

        // ================================
        // LEVEL HARGA (MURNI ARRAY NUMERIC)
        // ================================
        $level_harga = [];

        if ($stockBarang && $stockBarang->level_harga) {
            $raw = $stockBarang->level_harga;

            if (is_array($raw)) {
                $level_harga = array_values(array_map('intval', $raw));
            } elseif (is_string($raw)) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $level_harga = array_values(array_map('intval', $decoded));
                }
            }
        }

        // ================================
        // MASTER LEVEL HARGA
        // ================================
        $levelHargaMaster = LevelHarga::orderBy('id', 'asc')->get();

        $hargaMapping = [];
        foreach ($levelHargaMaster as $index => $lv) {
            $hargaMapping[$lv->id] = $level_harga[$index] ?? null;
        }

        // ================================
        // RESPONSE
        // ================================
        $data = [
            'stock' => $stockUtama,
            'hpp_awal' => $hppBaru,
            'hpp_baru' => $hppBaru,
            'total_harga_success' => $totalHargaSuccess,
            'total_qty_success' => $totalQtySuccess,
            'level_harga' => $level_harga,
        ];

        return $this->success($data, 200, 'Data berhasil diambil!');
    }

    public function getBarang(Request $request)
    {
        $userTokoId = $request->toko_id;

        $detail = StockBarangBatch::whereHas('stockBarang', function ($q) use ($request, $userTokoId) {
            $q->where('barang_id', $request->barang_id)
                ->where('toko_id', $userTokoId)->where('stok', '>', 0);
        })->orderByDesc('created_at')->get();

        if ($detail->isEmpty()) {
            return response()->json([
                'status_code' => 404,
                'errors' => true,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $data = $detail->map(function ($item) {
            $img = AssetGenerate::build("qrcodes/barang/{$item->stockBarang->barang->qrcode}.png");

            return [
                'id' => $item->id,
                'qty' => $item->qty_sisa ?? 0,
                'nama_barang' => TextGenerate::smartTail($item->stockBarang->barang->nama, 10, 30, 5),
                'nama_barang_label' => trim((string) preg_replace('/\s+/', ' ', $item->stockBarang->barang->nama ?? '')),
                'harga' => RupiahGenerate::build($item->harga_beli),
                'hpp_awal' => RupiahGenerate::build($item->hpp_awal),
                'hpp_baru' => RupiahGenerate::build($item->hpp_baru),
                'qrcode' => $item->stockBarang->barang->qrcode,
                'qrcode_path' => $img,
                'created_at' => $item->created_at
                    ? $item->created_at->format('Y-m-d H:i:s')
                    : null,
                'tanggal' => $item->created_at
                    ? $item->created_at->format('d/m/Y')
                    : null,
            ];
        });

        return $this->success($data, 200, 'Data berhasil diambil!');
    }

    public function getHpp(Request $request)
    {
        $id_barang = $request->input('barang_id');
        $qty_request = $request->input('qty');
        $harga_request = $request->input('harga');

        $stockBarang = StockBarang::where('barang_id', $id_barang)->where('toko_group_id', $request->toko_group_id)->first();

        if (! $stockBarang) {
            return response()->json([
                'hpp_lama' => (float) $harga_request,
                'hpp_baru' => (float) $harga_request,
                'stok_lama' => (int) $qty_request,
                'stok_baru' => (int) $qty_request,
            ]);
        }

        $stock = $stockBarang->stok;
        $hpp_lama = $stockBarang->hpp_baru;

        $totalQtyLama = $stock;
        $totalQtyBaru = $totalQtyLama + $qty_request;

        $totalHpp = ($totalQtyLama * $hpp_lama) + ($qty_request * $harga_request);
        $hpp_baru = $totalQtyBaru > 0
            ? round($totalHpp / $totalQtyBaru, 2)
            : 0.00;

        return response()->json([
            'hpp_lama' => (float) $hpp_lama,
            'hpp_baru' => (float) $hpp_baru,
            'stok_lama' => (int) $totalQtyLama,
            'stok_baru' => (int) $totalQtyBaru,
        ]);
    }

    public function updateHarga(Request $request)
    {
        $request->validate([
            'stock_barang_id' => 'required|integer|exists:stock_barang,id',
            'level_harga' => 'required|array|min:1',
            'level_harga.*' => 'required',
        ]);

        try {
            DB::beginTransaction();

            // 🔥 NORMALISASI → PASTI ANGKA
            $levelHarga = array_map(function ($harga) {
                return (int) preg_replace('/\D/', '', $harga);
            }, $request->level_harga);

            // 🔥 PAKSA JADI STRING DENGAN PETIK
            // hasil: "[33000,43000,45000]"
            $levelHargaString = '"' . json_encode($levelHarga) . '"';

            StockBarang::where('id', $request->stock_barang_id)
                ->update([
                    'level_harga' => $levelHargaString,
                ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Level harga berhasil diperbarui',
                'data' => $levelHargaString,
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
