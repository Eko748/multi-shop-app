<?php

namespace App\Http\Controllers\TransaksiBarang;

use App\Helpers\AssetGenerate;
use App\Helpers\FormatHarga;
use App\Helpers\HppGenerate;
use App\Helpers\KasJenisBarangGenerate;
use App\Helpers\LogAktivitasGenerate;
use App\Helpers\PinCheck;
use App\Helpers\RupiahGenerate;
use App\Helpers\TextGenerate;
use App\Http\Controllers\Controller;
use App\Imports\PembelianBarangImport;
use App\Models\Barang;
use App\Models\Hutang;
use App\Models\Kas;
use App\Models\LabaRugi;
use App\Models\LabaRugiTahunan;
use App\Models\LevelHarga;
use App\Models\PembelianBarang;
use App\Models\PembelianBarangDetail;
use App\Models\PembelianBarangDetailAdjustment;
use App\Models\PembelianBarangDetailTemp;
use App\Models\StockBarang;
use App\Models\StockBarangBatch;
use App\Models\Supplier;
use App\Services\KasService;
use App\Services\TransaksiBarang\PembelianBarangService;
use App\Traits\ApiResponse;
use App\Traits\HasFilter;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;

class PembelianBarangController extends Controller
{
    use ApiResponse, HasFilter;

    private array $menu = [];

    protected $service;

    public function __construct(PembelianBarangService $service)
    {
        $this->menu;
        $this->title = [
            'Data Pembelian Barang',
            'Detail Data',
        ];
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $menu = [$this->title[0], $this->label[1]];
        $LevelHarga = LevelHarga::all();

        return view('transaksi.pembelianbarang.index', compact('menu', 'LevelHarga'));
    }

    public function get(Request $request)
    {
        try {
            $filter = $this->makeFilter(
                $request,
                30,
                [
                    'toko_id' => $request->input('toko_id'),
                    'nota' => $request->input('nota'),
                ]
            );
            $data = $this->service->getAll($filter);

            return $this->success($data['data'], 200, 'Berhasil', $data['pagination']);
        } catch (Exception $e) {
            return $this->error(500, "Gagal mengambil data {$this->title[0]}", [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function getTemporary(Request $request)
    {
        try {
            $filter = $this->makeFilter(
                $request,
                30,
                [
                    'toko_id' => $request->input('toko_id'),
                    'id' => $request->input('pembelian_barang_id'),
                ]
            );
            $data = $this->service->getDetail($filter);

            return $this->success($data, 200, 'Berhasil');
        } catch (Exception $e) {
            return $this->error(500, "Gagal mengambil data {$this->title[0]}", [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_supplier' => 'required|exists:supplier,id',
            'tgl_nota' => 'required|date',
            'no_nota' => 'required|string',
            'tipe' => 'required|in:cash,hutang',
        ], [
            'no_nota.unique' => 'Nomor Nota sudah digunakan!',
            'tipe.in' => 'Tipe hanya boleh berisi cash atau hutang.',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            // pastikan jam diisi jika kosong
            $tglNota = Carbon::parse($request->tgl_nota);
            if ($tglNota->format('H:i:s') === '00:00:00') {
                $tglNota->setTimeFromTimeString(Carbon::now()->format('H:i:s'));
            }

            // simpan data pembelian
            $pembelian = PembelianBarang::create([
                'id_supplier' => $request->id_supplier,
                'id_users' => $user->id,
                'no_nota' => $request->no_nota,
                'tgl_nota' => $tglNota,
                'tipe' => $request->tipe,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'no_nota' => $pembelian->no_nota,
                'nama_supplier' => $pembelian->supplier->nama_supplier ?? '-',
                'tgl_nota' => Carbon::parse($pembelian->tgl_nota)->format('Y-m-d H:i:s'),
                'id_pembelian' => $pembelian->id,
                'tipe' => $pembelian->tipe,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function detail()
    {
        $menu = [$this->title[0], $this->label[1], $this->title[1]];

        return view('transaksi.pembelianbarang.detail', compact('menu'));
    }

    public function getDetail(Request $request)
    {
        $id = $request->input('pembelian_barang_id');

        if (! $id) {
            return response()->json([
                'status' => 'error',
                'errors' => true,
                'status_code' => 400,
                'message' => 'ID Pembelian tidak ditemukan',
            ], 400);
        }

        $limit = ($request->has('limit') && $request->limit <= 300) ? (int) $request->limit : 50;
        $searchTerm = strtolower(trim($request->input('search', '')));

        $pembelian = PembelianBarang::with('supplier:id,nama')->find($id);

        if (! $pembelian) {
            return response()->json([
                'status' => 'error',
                'errors' => true,
                'status_code' => 404,
                'message' => 'Pembelian tidak ditemukan',
            ], 404);
        }

        $detailQuery = PembelianBarangDetail::with([
            'barang:id,nama,qrcode',
            'stockBarangBatch:id,qty_masuk,qty_sisa',
        ])
            ->where('pembelian_barang_id', $id);

        if (! empty($searchTerm)) {
            $detailQuery->whereHas('barang', function ($q) use ($searchTerm) {
                $q->whereRaw('LOWER(nama) LIKE ?', ["%{$searchTerm}%"]);
            });
        }

        $totalHargaSemua = PembelianBarangDetail::where('pembelian_barang_id', $id)->sum('subtotal');

        $paginated = $detailQuery->paginate($limit);
        $detailItems = $paginated->items();

        $mappedDetails = collect($detailItems)->map(function ($item) {
            $img = AssetGenerate::build("qrcodes/barang/{$item->barang->qrcode}.png");

            return [
                'id' => $item->id,
                'qrcode' => $item->barang->qrcode,
                'qrcode_path' => $img,
                'nama_barang' => TextGenerate::smartTail($item->barang->nama, 10, 30, 5),
                'nama_barang_label' => mb_substr(trim((string) preg_replace('/\s+/', ' ', $item->barang->nama ?? '')), 0, 30),
                'qty' => $item->qty,
                'format_harga_barang' => RupiahGenerate::build($item->harga_beli),
                'harga_barang' => TextGenerate::numeric($item->harga_beli),
                'total_harga' => RupiahGenerate::build($item->subtotal),
                'qty_out' => ($item->stockBarangBatch->qty_masuk - $item->stockBarangBatch->qty_sisa) ?? 0,
                'qty_now' => $item->stockBarangBatch->qty_sisa ?? 0,
                'tanggal' => $item->created_at
                    ? $item->created_at->format('d/m/Y')
                    : null,
            ];
        });

        return response()->json([
            'data' => [
                'no_nota' => $pembelian->nota,
                'nama_supplier' => $pembelian->supplier->nama ?? '-',
                'tgl_nota' => $pembelian->verified_at->format('Y-m-d H:i:s'),
                'detail' => $mappedDetails,
                'sub_total' => RupiahGenerate::build($totalHargaSemua),
                'total' => RupiahGenerate::build($totalHargaSemua),
            ],
            'status_code' => 200,
            'errors' => false,
            'message' => 'Sukses',
            'pagination' => [
                'total' => $paginated->total(),
                'per_page' => $paginated->perPage(),
                'current_page' => $paginated->currentPage(),
                'total_pages' => $paginated->lastPage(),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $id = $request->id;

        $rules = [
            'toko_group_id' => 'required|integer|exists:toko_group,id',
            'toko_id' => 'required|integer|exists:toko,id',
            'created_by' => 'required|integer',
            'id' => 'required|integer',
            'nota' => 'required|string',
            'tipe' => 'required|string',
            'supplier_id' => 'required|integer',
            'tanggal' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.id_barang' => 'required|integer',
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.harga_barang' => 'required|numeric|min:0',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak lengkap, pastikan semua input diisi.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Instantiate StockBulananService
            $stockBulananService = app(\App\Services\StockBulananService::class);

            $pembelian = PembelianBarang::findOrFail($id);
            $totalItem = 0;
            $totalNilai = 0;
            $counter = 1;

            foreach ($request->items as $index => $item) {
                $id_barang = $item['id_barang'];
                $qty = $item['qty'];
                $harga_barang = $item['harga_barang'];
                $levelHargaFromFront = $item['level_harga'] ?? [];

                $stockBarang = StockBarang::firstOrNew([
                    'barang_id' => $id_barang,
                    'toko_group_id' => $request->toko_group_id,
                ]);

                $stock_sebelum = $stockBarang->stok ?? 0;

                // Ambil batch terakhir untuk mendapatkan HPP terakhir yang benar
                $lastBatch = null;
                if ($stockBarang->id) {
                    $lastBatch = StockBarangBatch::where('stock_barang_id', $stockBarang->id)
                        ->orderBy('id', 'desc')
                        ->first();
                }

                // HPP sebelum dihitung ulang
                if ($lastBatch) {
                    // Ada batch sebelumnya → pakai hpp_baru batch terakhir
                    $hpp_sebelum = $lastBatch->hpp_baru;
                } else {
                    // Batch pertama → pakai harga pembelian
                    $hpp_sebelum = $harga_barang;
                }

                // Simpan untuk batch (ini yang dimasukkan ke batch sebagai hpp_awal)
                $hpp_awal = $hpp_sebelum;

                // Hitung nilai total sebelum
                $nilai_total_sebelum = $stock_sebelum * $hpp_sebelum;

                // Nilai pembelian sekarang
                $nilai_pembelian_baru = $qty * $harga_barang;

                // Total stok setelah transaksi
                $total_stok_baru = $stock_sebelum + $qty;

                // Hitung HPP baru (Moving Average)
                $hpp_baru = $total_stok_baru > 0
                    ? ($nilai_total_sebelum + $nilai_pembelian_baru) / $total_stok_baru
                    : $hpp_sebelum;

                // Simpan ke StockBarang
                $stockBarang->stok = $total_stok_baru;
                $stockBarang->hpp_awal = $hpp_awal;      // nilai sebelum dihitung ulang
                $stockBarang->hpp_baru = $hpp_baru;      // hasil akhir update
                $stockBarang->toko_group_id = $request->toko_group_id;
                $stockBarang->level_harga = json_encode($levelHargaFromFront);
                $stockBarang->save();

                $batch = StockBarangBatch::create([
                    'toko_id' => $request->toko_id,
                    // 'qrcode'       => QrGenerator::generate('QR-PB-')['value'],
                    'stock_barang_id' => $stockBarang->id,
                    'qty_masuk' => $qty,
                    'qty_sisa' => $qty,
                    'harga_beli' => $harga_barang,
                    'hpp_awal' => $hpp_awal,
                    'hpp_baru' => $hpp_baru,
                    'supplier_id' => $pembelian->supplier_id,
                ]);

                $detail = PembelianBarangDetail::updateOrCreate(
                    [
                        'pembelian_barang_id' => $pembelian->id,
                        'barang_id' => $id_barang,
                        'stock_barang_batch_id' => $batch->id,
                    ],
                    [
                        'qty' => $qty,
                        'harga_beli' => $harga_barang,
                        'subtotal' => $qty * $harga_barang,
                    ]
                );

                $detail->save();

                $batch->sumber_type = PembelianBarangDetail::class;
                $batch->sumber_id = $detail->id;
                $batch->save();

                // =========================================================================
                // PENERAPAN STOCK BULANAN SERVICE (STOK MASUK / IN)
                // =========================================================================
                // Ambil jenis_barang_id dari relasi barang
                $barang = \App\Models\Barang::find($id_barang);
                if ($barang && $barang->jenis_barang_id) {
                    $stockBulananService->tambahStokMasuk(
                        tokoId: $request->toko_id,
                        jenisBarangId: $barang->jenis_barang_id,
                        qty: $qty,
                        nilaiAset: $qty * $harga_barang,
                        tanggal: $request->tanggal
                    );
                }

                $totalItem += $detail->qty;
                $totalNilai += $detail->subtotal;

                $counter++;
            }

            $limitTotal = Kas::find($pembelian->kas_id);

            if ($totalNilai > (float) $limitTotal->saldo && $pembelian->tipe == 'cash') {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Total nilai pembelian melebihi sumber dana yang dipilih.',
                ], 422);
            }

            $pembelian->status = 'success';
            $pembelian->qty = $totalItem;
            $pembelian->total = $totalNilai;
            $pembelian->verified_by = $request->created_by;
            $pembelian->verified_at = now();

            if ($pembelian->tipe == 'cash') {
                $pembelian->status = 'success';
                $suplier = Supplier::where('id', $pembelian->supplier_id)->first();

                KasService::out(
                    toko_id: $pembelian->kas->toko_id,
                    jenis_barang_id: $pembelian->kas->jenis_barang_id,
                    tipe_kas: $pembelian->kas->tipe_kas,
                    total_nominal: $totalNilai,
                    item: $pembelian->kas->tipe_kas,
                    kategori: 'Pembelian Barang',
                    keterangan: $suplier->nama,
                    sumber: $pembelian,
                    tanggal: $request->tanggal,
                    laba: false
                );
            } elseif ($pembelian->tipe == 'hutang') {
                $pembelian->status = 'completed_debt';
                $nominal = RupiahGenerate::build($pembelian->total);

                $firstDetail = PembelianBarangDetail::where('pembelian_barang_id', $pembelian->id)
                    ->first();

                $kasJenisBarang = $firstDetail && $firstDetail->barang
                    ? $firstDetail->barang->jenis_barang_id
                    : null;

                $hutang = Hutang::create([
                    'kas_id' => $pembelian->kas_id,
                    'toko_id' => $request->toko_id,
                    'hutang_tipe_id' => 1,
                    'keterangan' => "Hutang Pembelian Barang Nota {$pembelian->nota}",
                    'nominal' => $pembelian->total,
                    'sisa' => $pembelian->total,
                    'status' => false,
                    'jangka' => 2,
                    'sumber_type' => PembelianBarang::class,
                    'sumber_id' => $pembelian->id,
                    'tanggal' => $pembelian->tanggal,
                    'created_by' => $request->created_by,
                ]);

                $kas = KasJenisBarangGenerate::labelForKas($hutang);

                $description = "Hutang ditambahkan pada {$kas} senilai Rp {$nominal} (ID {$hutang->id})";

                LogAktivitasGenerate::store(
                    logName: 'Hutang',
                    subjectType: Hutang::class,
                    subjectId: $hutang->id,
                    event: 'Tambah Data',
                    properties: [
                        'changes' => [
                            'new' => [
                                'nominal' => $hutang->nominal,
                                'tanggal' => $hutang->tanggal,
                                'kas' => $kas,
                            ],
                        ],
                    ],
                    description: $description,
                    userId: $request->created_by,
                    message: filled($request->keterangan)
                        ? $request->keterangan
                        : '(Sistem) Hutang dibuat.'
                );

                KasService::neutralIN(
                    toko_id: $hutang->toko_id,
                    jenis_barang_id: $kasJenisBarang,
                    tipe_kas: 'kecil',
                    total_nominal: $hutang->nominal,
                    item: 'hutang',
                    kategori: 'Hutang',
                    keterangan: $hutang->hutangTipe->tipe ?? 'Hutang Lainnya',
                    sumber: $hutang,
                    tanggal: $hutang->tanggal,
                );
            }

            $pembelian->save();

            PembelianBarangDetailTemp::where('pembelian_barang_id', $pembelian->id)
                ->delete();

            DB::commit();

            return $this->success(null, 201, "Pembelian Barang Nota {$pembelian->nota} disimpan.");
        } catch (\Exception $e) {
            DB::rollBack();

            return $this->error(500, "Gagal mengambil data {$this->title[0]}", [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    // public function putDetail(Request $request)
    // {
    //     $request->validate([
    //         'id' => 'required|integer|exists:pembelian_barang_detail,id',
    //         'qty' => 'required|numeric|min:1',
    //         'harga_barang' => 'required|numeric|min:0',
    //         'user_id' => 'required|integer|exists:users,id',
    //     ]);

    //     DB::beginTransaction();
    //     try {
    //         // Instantiate Service
    //         $stockBulananService = app(\App\Services\StockBulananService::class);

    //         $detail = PembelianBarangDetail::with([
    //             'pembelianBarang',
    //             'stockBarangBatch.stockBarang.barang',
    //         ])->lockForUpdate()->findOrFail($request->id);

    //         $pembelian = $detail->pembelianBarang;
    //         $editedBatch = $detail->stockBarangBatch;
    //         $stockBarang = $editedBatch->stockBarang;

    //         $oldQty = $detail->qty;
    //         $oldHarga = $detail->harga_beli;
    //         $oldSubtotal = $oldQty * $oldHarga;

    //         $newQty = $request->qty;
    //         $newHarga = $request->harga_barang;
    //         $newSubtotal = $newQty * $newHarga;

    //         $deltaQty = $newQty - $oldQty;
    //         $deltaNilai = $newSubtotal - $oldSubtotal;

    //         $qtyKeluar = $editedBatch->qty_masuk - $editedBatch->qty_sisa;
    //         $qtySisa = $editedBatch->qty_sisa;

    //         if ($newQty < $qtyKeluar) {
    //             throw new \Exception(
    //                 "Qty tidak boleh kurang dari yang sudah keluar ({$qtyKeluar})"
    //             );
    //         }

    //         /**
    //          * =====================================================
    //          * HITUNG ADJUSTMENT
    //          * =====================================================
    //          */
    //         $selisihHarga = $newHarga - $oldHarga;
    //         $nominalLabaRugi = $qtyKeluar * $selisihHarga;
    //         $nominalStok = $qtySisa * $selisihHarga;

    //         if (
    //             $oldQty != $newQty ||
    //             $oldHarga != $newHarga
    //         ) {
    //             PembelianBarangDetailAdjustment::create([
    //                 'toko_id' => $pembelian->toko_id,
    //                 'pembelian_barang_id' => $pembelian->id,
    //                 'pembelian_barang_detail_id' => $detail->id,
    //                 'stock_barang_batch_id' => $editedBatch->id,

    //                 'old_qty' => $oldQty,
    //                 'new_qty' => $newQty,

    //                 'old_harga' => $oldHarga,
    //                 'new_harga' => $newHarga,

    //                 'selisih_harga' => $selisihHarga,

    //                 'nominal_laba_rugi' => $nominalLabaRugi,
    //                 'nominal_stok' => $nominalStok,

    //                 'created_by' => $request->user_id,
    //             ]);
    //         }

    //         if ($qtyKeluar > 0) {

    //             $selisihHarga = $newHarga - $oldHarga;
    //             $labaNominal = abs($qtyKeluar * $selisihHarga);

    //             $tokoId = $pembelian->toko_id;
    //             $tahunNow = Carbon::parse($pembelian->tanggal)->year;
    //             $bulanNow = Carbon::parse($pembelian->tanggal)->month;

    //             /**
    //              * harga beli naik = out (beban bertambah)
    //              * harga beli turun = in (beban berkurang / laba naik)
    //              */
    //             $tipe = $selisihHarga > 0 ? ['out'] : ['in'];

    //             /* ============================
    //             | LABA RUGI BULANAN
    //             ==============================*/
    //             $labaRugi = LabaRugi::firstOrCreate(
    //                 [
    //                     'toko_id' => $tokoId,
    //                     'tahun' => $tahunNow,
    //                     'bulan' => $bulanNow,
    //                 ],
    //                 [
    //                     'pendapatan' => 0,
    //                     'beban' => 0,
    //                     'laba_bersih' => 0,
    //                 ]
    //             );

    //             if ($tipe[0] === 'in') {
    //                 $labaRugi->pendapatan += $labaNominal;
    //             } elseif ($tipe[0] === 'out') {
    //                 $labaRugi->beban += $labaNominal;
    //             }

    //             $labaRugi->laba_bersih = $labaRugi->pendapatan - $labaRugi->beban;
    //             $labaRugi->save();

    //             /* ============================
    //             | LABA RUGI TAHUNAN
    //             ==============================*/
    //             $labaRugiTahunan = LabaRugiTahunan::firstOrCreate(
    //                 [
    //                     'toko_id' => $tokoId,
    //                     'tahun' => $tahunNow,
    //                 ],
    //                 [
    //                     'pendapatan' => 0,
    //                     'beban' => 0,
    //                     'laba_bersih' => 0,
    //                 ]
    //             );

    //             if ($tipe[0] === 'in') {
    //                 $labaRugiTahunan->pendapatan += $labaNominal;
    //             } elseif ($tipe[0] === 'out') {
    //                 $labaRugiTahunan->beban += $labaNominal;
    //             }

    //             $labaRugiTahunan->laba_bersih = $labaRugiTahunan->pendapatan - $labaRugiTahunan->beban;
    //             $labaRugiTahunan->save();
    //         }

    //         $detail->update([
    //             'qty' => $newQty,
    //             'harga_beli' => $newHarga,
    //             'subtotal' => $newSubtotal,
    //         ]);

    //         $batches = StockBarangBatch::where('stock_barang_id', $stockBarang->id)
    //             ->orderBy('tanggal')
    //             ->orderBy('id')
    //             ->lockForUpdate()
    //             ->get();

    //         $hppStockLama = $stockBarang->hpp_baru;
    //         $prevHpp = null;

    //         foreach ($batches as $batch) {

    //             // kalau ini batch yang diedit
    //             if ($batch->id === $editedBatch->id) {
    //                 $batch->qty_masuk = $newQty;
    //                 $batch->qty_sisa = $newQty - $qtyKeluar;
    //                 $batch->harga_beli = $newHarga;
    //             }

    //             // set hpp_awal
    //             if ($prevHpp !== null) {
    //                 $batch->hpp_awal = $prevHpp;
    //             }

    //             // hitung hpp_akhir batch
    //             if ($batch->qty_masuk > 0) {
    //                 $batch->hpp_baru = (
    //                     ($batch->hpp_awal * $batch->stok_awal)
    //                     + ($batch->qty_masuk * $batch->harga_beli)
    //                 ) / ($batch->stok_awal + $batch->qty_masuk);
    //             } else {
    //                 $batch->hpp_baru = $batch->hpp_awal;
    //             }

    //             $batch->save();

    //             $prevHpp = $batch->hpp_baru;
    //         }

    //         $stockBarang->update([
    //             'stok' => $stockBarang->stok + $deltaQty,
    //             'hpp_awal' => $hppStockLama, // SEBELUM DIUBAH
    //             'hpp_baru' => $prevHpp,      // HPP AKHIR BATCH TERAKHIR
    //         ]);

    //         $pembelian->update([
    //             'qty' => $pembelian->qty + $deltaQty,
    //             'total' => $pembelian->total + $deltaNilai,
    //         ]);

    //         // =========================================================================
    //         // PENERAPAN STOCK BULANAN SERVICE (ADJUSTMENT STOK PEMBELIAN)
    //         // =========================================================================
    //         $jenisBarangId = $stockBarang->barang->jenis_barang_id ?? null;
    //         if ($jenisBarangId && ($deltaQty != 0 || $deltaNilai != 0)) {
    //             if ($deltaQty >= 0) {
    //                 // Jika ada penambahan Qty / Nilai Aset Pembelian
    //                 $stockBulananService->tambahStokMasuk(
    //                     tokoId: $pembelian->toko_id,
    //                     jenisBarangId: $jenisBarangId,
    //                     qty: $deltaQty,
    //                     nilaiAset: $deltaNilai,
    //                     tanggal: $pembelian->tanggal
    //                 );
    //             } else {
    //                 // Jika Qty / Nilai Aset Pembelian berkurang
    //                 $stockBulananService->kurangiStokKeluar(
    //                     tokoId: $pembelian->toko_id,
    //                     jenisBarangId: $jenisBarangId,
    //                     qty: abs($deltaQty),
    //                     nilaiAset: abs($deltaNilai),
    //                     tanggal: $pembelian->tanggal
    //                 );
    //             }
    //         }

    //         HppGenerate::recalcHpp($stockBarang->id);

    //         if ($pembelian->tipe === 'cash' && $deltaNilai != 0) {
    //             KasService::updatePembelianBarang(
    //                 pembelian: $pembelian,
    //                 deltaNominal: $deltaNilai,
    //                 userId: $request->user_id
    //             );
    //         }

    //         if ($pembelian->tipe === 'hutang' && $deltaNilai != 0) {
    //             $hutang = Hutang::where('sumber_type', PembelianBarang::class)
    //                 ->where('sumber_id', $pembelian->id)
    //                 ->lockForUpdate()
    //                 ->first();

    //             if (! $hutang) {
    //                 throw new \Exception('Data hutang tidak ditemukan');
    //             }

    //             $totalDibayar = $hutang->nominal - $hutang->sisa;

    //             if ($totalDibayar > 0) {
    //                 throw new \Exception('Tidak bisa edit pembelian karena hutang sudah pernah dibayar');
    //             }

    //             $oldNominal = $hutang->nominal;
    //             $newNominal = $oldNominal + $deltaNilai;

    //             if ($newNominal < 0) {
    //                 throw new \Exception('Nominal hutang tidak valid');
    //             }

    //             // Update hutang
    //             $hutang->update([
    //                 'nominal' => $newNominal,
    //                 'sisa' => $hutang->sisa + $deltaNilai,
    //             ]);

    //             // Ambil jenis barang
    //             $firstDetail = PembelianBarangDetail::where('pembelian_barang_id', $pembelian->id)->first();

    //             $kasJenisBarang = $firstDetail && $firstDetail->barang
    //                 ? $firstDetail->barang->jenis_barang_id
    //                 : null;

    //             // Update kas (mirroring logic di update())
    //             if ($deltaNilai > 0) {

    //                 // Hutang bertambah
    //                 KasService::neutralIN(
    //                     toko_id: $hutang->toko_id,
    //                     jenis_barang_id: $kasJenisBarang,
    //                     tipe_kas: 'kecil',
    //                     total_nominal: $deltaNilai,
    //                     item: 'hutang',
    //                     kategori: 'Hutang',
    //                     keterangan: $hutang->hutangTipe->tipe ?? 'Hutang Lainnya',
    //                     sumber: $hutang,
    //                     tanggal: $hutang->tanggal,
    //                 );

    //                 KasService::in(
    //                     toko_id: $hutang->toko_id,
    //                     jenis_barang_id: $kasJenisBarang,
    //                     tipe_kas: 'kecil',
    //                     total_nominal: $deltaNilai,
    //                     item: 'kecil',
    //                     kategori: 'Hutang',
    //                     keterangan: $hutang->hutangTipe->tipe ?? 'Hutang Lainnya',
    //                     sumber: $hutang,
    //                     tanggal: $hutang->tanggal,
    //                     laba: false
    //                 );
    //             } else {

    //                 // Hutang berkurang
    //                 $absDelta = abs($deltaNilai);

    //                 KasService::neutralOUT(
    //                     toko_id: $hutang->toko_id,
    //                     jenis_barang_id: $kasJenisBarang,
    //                     tipe_kas: 'kecil',
    //                     total_nominal: $absDelta,
    //                     item: 'hutang',
    //                     kategori: 'Hutang',
    //                     keterangan: $hutang->hutangTipe->tipe ?? 'Hutang Lainnya',
    //                     sumber: $hutang,
    //                     tanggal: $hutang->tanggal,
    //                 );

    //                 KasService::out(
    //                     toko_id: $hutang->toko_id,
    //                     jenis_barang_id: $kasJenisBarang,
    //                     tipe_kas: 'kecil',
    //                     total_nominal: $absDelta,
    //                     item: 'kecil',
    //                     kategori: 'Hutang',
    //                     keterangan: $hutang->hutangTipe->tipe ?? 'Hutang Lainnya',
    //                     sumber: $hutang,
    //                     tanggal: $hutang->tanggal,
    //                     laba: false
    //                 );
    //             }

    //             // Logging
    //             LogAktivitasGenerate::store(
    //                 logName: 'Hutang',
    //                 subjectType: Hutang::class,
    //                 subjectId: $hutang->id,
    //                 event: 'Update Data',
    //                 properties: [
    //                     'changes' => [
    //                         'old' => [
    //                             'nominal' => $oldNominal,
    //                         ],
    //                         'new' => [
    //                             'nominal' => $newNominal,
    //                         ],
    //                     ],
    //                 ],
    //                 description: "Update nominal hutang dari {$oldNominal} menjadi {$newNominal}",
    //                 userId: $request->user_id,
    //                 message: '(Sistem) Update hutang dari edit pembelian.'
    //             );
    //         }

    //         DB::commit();

    //         return $this->success(null, 200, 'Detail pembelian berhasil diperbarui');
    //     } catch (\Throwable $e) {
    //         DB::rollBack();

    //         return $this->error(500, 'Gagal update detail pembelian', [
    //             'exception' => $e->getMessage(),
    //         ]);
    //     }
    // }

    // public function deleteDetail(Request $request)
    // {
    //     $request->validate([
    //         'id' => 'required|integer|exists:pembelian_barang_detail,id',
    //         'deleted_by' => 'required|integer|exists:users,id',
    //         'pin' => 'required',
    //         'toko_id' => 'required|integer|exists:toko,id',
    //         'message' => 'required|string',
    //     ]);

    //     $pinCheck = PinCheck::validate($request->toko_id, $request->pin);

    //     if (! $pinCheck['status']) {
    //         return $this->error(403, $pinCheck['message']);
    //     }

    //     DB::beginTransaction();

    //     try {
    //         // Instantiate Service
    //         $stockBulananService = app(\App\Services\StockBulananService::class);

    //         $detail = PembelianBarangDetail::with([
    //             'pembelianBarang',
    //             'stockBarangBatch.stockBarang',
    //             'barang',
    //         ])->lockForUpdate()->findOrFail($request->id);

    //         $pembelian = $detail->pembelianBarang;
    //         $batch = $detail->stockBarangBatch;
    //         $stockBarang = $batch->stockBarang;

    //         $qty = $detail->qty;
    //         $nilai = $detail->subtotal;

    //         // 🔒 VALIDASI: tidak boleh jika sudah ada barang keluar
    //         $qtyKeluar = $batch->qty_masuk - $batch->qty_sisa;

    //         if ($qtyKeluar > 0) {
    //             throw new \Exception(
    //                 "Tidak bisa hapus, Barang sudah terjual / keluar sebanyak {$qtyKeluar} qty"
    //             );
    //         }

    //         // =========================
    //         // 🔥 HANDLE HUTANG
    //         // =========================
    //         if ($pembelian->tipe === 'hutang') {

    //             $hutang = Hutang::where('sumber_type', PembelianBarang::class)
    //                 ->where('sumber_id', $pembelian->id)
    //                 ->lockForUpdate()
    //                 ->first();

    //             if (! $hutang) {
    //                 throw new \Exception('Data hutang tidak ditemukan');
    //             }

    //             $totalDibayar = $hutang->nominal - $hutang->sisa;

    //             if ($totalDibayar > 0) {
    //                 throw new \Exception(
    //                     'Tidak bisa hapus karena hutang sudah pernah dibayar'
    //                 );
    //             }

    //             $oldNominal = $hutang->nominal;
    //             $newNominal = $oldNominal - $nilai;

    //             if ($newNominal < 0) {
    //                 throw new \Exception('Nominal hutang tidak valid');
    //             }

    //             $hutang->update([
    //                 'nominal' => $newNominal,
    //                 'sisa' => $hutang->sisa - $nilai,
    //             ]);

    //             $kasJenisBarang = $detail->barang
    //                 ? $detail->barang->jenis_barang_id
    //                 : null;

    //             KasService::neutralOUT(
    //                 toko_id: $hutang->toko_id,
    //                 jenis_barang_id: $kasJenisBarang,
    //                 tipe_kas: 'kecil',
    //                 total_nominal: $nilai,
    //                 item: 'hutang',
    //                 kategori: 'Hutang',
    //                 keterangan: $hutang->hutangTipe->tipe ?? 'Hutang Lainnya',
    //                 sumber: $hutang,
    //                 tanggal: $hutang->tanggal,
    //             );

    //             KasService::out(
    //                 toko_id: $hutang->toko_id,
    //                 jenis_barang_id: $kasJenisBarang,
    //                 tipe_kas: 'kecil',
    //                 total_nominal: $nilai,
    //                 item: 'kecil',
    //                 kategori: 'Hutang',
    //                 keterangan: $hutang->hutangTipe->tipe ?? 'Hutang Lainnya',
    //                 sumber: $hutang,
    //                 tanggal: $hutang->tanggal,
    //                 laba: false
    //             );

    //             LogAktivitasGenerate::store(
    //                 logName: 'Hutang',
    //                 subjectType: Hutang::class,
    //                 subjectId: $hutang->id,
    //                 event: 'Delete Detail Pembelian Barang',
    //                 properties: [
    //                     'changes' => [
    //                         'old' => ['nominal' => $oldNominal],
    //                         'new' => ['nominal' => $newNominal],
    //                     ],
    //                 ],
    //                 description: 'Pengurangan hutang karena hapus item pembelian',
    //                 userId: $request->deleted_by,
    //                 message: $request->message
    //             );
    //         }

    //         // =========================
    //         // 🔥 HANDLE CASH
    //         // =========================
    //         if ($pembelian->tipe === 'cash') {

    //             KasService::updatePembelianBarang(
    //                 pembelian: $pembelian,
    //                 deltaNominal: -$nilai,
    //                 userId: $request->deleted_by,
    //                 edit: false
    //             );
    //         }

    //         // =========================================================================
    //         // PENERAPAN STOCK BULANAN SERVICE (PENGURANGAN STOK MASUK / PEMBELIAN)
    //         // =========================================================================
    //         $jenisBarangId = $detail->barang->jenis_barang_id ?? null;
    //         if ($jenisBarangId) {
    //             $stockBulananService->kurangiStokKeluar(
    //                 tokoId: $pembelian->toko_id,
    //                 jenisBarangId: $jenisBarangId,
    //                 qty: $qty,
    //                 nilaiAset: $nilai,
    //                 tanggal: $pembelian->tanggal
    //             );
    //         }

    //         // =========================
    //         // 🔥 DELETE BATCH DULU
    //         // =========================
    //         $stockBarangId = $batch->stock_barang_id;

    //         $batch->delete();

    //         // =========================
    //         // 🔥 UPDATE PEMBELIAN
    //         // =========================
    //         $pembelian->update([
    //             'qty' => $pembelian->qty - $qty,
    //             'total' => $pembelian->total - $nilai,
    //         ]);

    //         // =========================
    //         // 🔥 DELETE DETAIL
    //         // =========================
    //         $detail->delete();

    //         // =========================
    //         // 🔥 RECALC HPP + STOK
    //         // =========================
    //         HppGenerate::recalcHpp($stockBarangId);

    //         DB::commit();

    //         return $this->success(
    //             null,
    //             200,
    //             'Detail pembelian berhasil dihapus'
    //         );
    //     } catch (\Throwable $e) {

    //         DB::rollBack();

    //         return $this->error(500, $e->getMessage(), [
    //             'exception' => $e->getMessage(),
    //         ]);
    //     }
    // }

    public function postTemp(Request $request)
    {
        try {
            $request->validate([
                'id_pembelian' => 'nullable|exists:pembelian_barang,id',
                'id_barang' => 'required|exists:barang,id',
                'toko_id' => 'required|integer|exists:toko,id',

                'qty' => 'required|numeric|min:1',
                'harga_barang' => 'required|numeric|min:1',

                'level_harga' => 'nullable|array',
                'level_harga.*' => 'numeric|min:0',

                'hpp_awal' => 'required|numeric|min:0',
                'hpp_baru' => 'required|numeric|min:0',

                'toko_group_id' => 'required_without:id_pembelian',
                'supplier_id' => 'required_without:id_pembelian|exists:supplier,id',
                'kas_id' => 'required_without:id_pembelian|exists:kas,id',
                'nota' => 'required_without:id_pembelian|string|max:255',
                'tanggal' => 'required_without:id_pembelian|date',
                'tipe' => 'required_without:id_pembelian|string|max:50',
            ]);

            $idPembelian = $request->id_pembelian;
            $levelHarga = FormatHarga::array($request->level_harga);

            if ($idPembelian === null) {
                $pembelian = PembelianBarang::create([
                    'toko_id' => $request->toko_id,
                    'toko_group_id' => $request->toko_group_id,
                    'supplier_id' => $request->supplier_id,
                    'kas_id' => $request->kas_id,
                    'nota' => $request->nota,
                    'tanggal' => $request->tanggal,
                    'tipe' => $request->tipe,
                    'created_by' => $request->created_by,
                ]);

                $idPembelian = $pembelian->id;
            }

            StockBarang::updateOrCreate(
                [
                    'barang_id' => $request->id_barang,
                    'toko_group_id' => $request->toko_group_id,
                ],
                [
                    'level_harga' => json_encode($levelHarga), // ✅ FIX
                    'hpp_awal' => (float) $request->hpp_awal,
                    'hpp_baru' => (float) $request->hpp_baru,
                ]
            );

            $tempDetail = PembelianBarangDetailTemp::create([
                'pembelian_barang_id' => $idPembelian,
                'barang_id' => $request->id_barang,
                'qty' => $request->qty,
                'harga_beli' => $request->harga_barang,
                'subtotal' => $request->qty * $request->harga_barang,
                'level_harga' => json_encode($levelHarga), // ✅ FIX
            ]);

            return response()->json([
                'status' => 'success',
                'data' => $tempDetail,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'line' => $e->getLine(),
                'msg' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteTemp(Request $request)
    {
        try {
            $request->validate([
                'id_pembelian' => 'required|exists:pembelian_barang_detail_temp,pembelian_barang_id',
                'id_barang' => 'required|exists:pembelian_barang_detail_temp,barang_id',
                'toko_group_id' => 'required|exists:toko_group,id',
                'toko_id' => 'required|integer|exists:toko,id',
            ]);

            DB::beginTransaction();

            // Ambil data yang akan dihapus (untuk undo)
            $temp = PembelianBarangDetailTemp::where('pembelian_barang_id', $request->id_pembelian)
                ->where('barang_id', $request->id_barang)
                ->first();

            if (! $temp) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            // Hapus temp
            $temp->delete();

            // ================================
            // REHITUNG ULANG STOCK & HPP
            // ================================
            $stockBarang = StockBarang::where('barang_id', $request->id_barang)
                ->where('toko_group_id', $request->toko_group_id)
                ->first();

            if ($stockBarang) {

                // Ambil sisa temp
                $sisaTemp = PembelianBarangDetailTemp::where('barang_id', $request->id_barang)
                    ->where('pembelian_barang_id', $request->id_pembelian)
                    ->get();

                if ($sisaTemp->count() > 0) {

                    // 🔥 Hitung ulang HPP dari sisa temp
                    $totalQty = $sisaTemp->sum('qty');
                    $totalHarga = $sisaTemp->sum('subtotal');

                    $hppBaru = $totalQty > 0
                        ? round($totalHarga / $totalQty, 2)
                        : 0;

                    $stockBarang->update([
                        'hpp_baru' => $hppBaru,
                    ]);
                } else {

                    // 🔥 Tidak ada temp → rollback ke hpp_awal
                    $stockBarang->update([
                        'hpp_baru' => $stockBarang->hpp_awal,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil di-undo',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'line' => $e->getLine(),
                'msg' => $e->getMessage(),
            ], 500);
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $import = new PembelianBarangImport;
            Excel::import($import, $request->file('file'));

            // Cek jika ada error dari dalam import
            if (! empty($import->getErrors())) {
                return back()->with('warning', $import->getErrors());
            }

            return back()->with('success', 'Data berhasil diimpor!');
        } catch (ExcelValidationException $e) {
            // Tangani error bawaan Laravel Excel
            $failures = $e->failures();
            $messages = [];

            foreach ($failures as $failure) {
                $row = $failure->row(); // row di excel
                $attribute = $failure->attribute(); // kolom yang gagal
                $errors = $failure->errors(); // array of messages

                foreach ($errors as $error) {
                    $messages[] = "Baris {$row} kolom {$attribute}: {$error}";
                }
            }

            return back()->with('error', $messages);
        } catch (\Exception $e) {
            // Tangani exception umum
            return back()->with('error', 'Terjadi kesalahan saat mengimpor data: '.$e->getMessage());
        }
    }

    /**
     * Edit detail pembelian.
     *
     * Aturan periode:
     * - Transaksi bulan berjalan  -> dicatat di tanggal transaksi aslinya.
     * - Transaksi bulan lalu      -> data historis laporan TIDAK disentuh,
     *                                selisih dicatat sebagai penyesuaian
     *                                di bulan berjalan ($tanggalEfektif).
     */
    public function putDetail(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:pembelian_barang_detail,id',
            'qty' => 'required|numeric|min:1',
            'harga_barang' => 'required|numeric|min:0',
            'user_id' => 'required|integer|exists:users,id',
            // wajib hanya untuk koreksi lintas periode (dicek di bawah)
            'toko_id' => 'nullable|integer|exists:toko,id',
            'pin' => 'nullable|string',
            'message' => 'nullable|string',
        ]);

        // Maksimal berapa bulan ke belakang yang boleh dikoreksi
        $maxBulanKebelakang = 3;

        DB::beginTransaction();
        try {
            $stockBulananService = app(\App\Services\StockBulananService::class);

            $detail = PembelianBarangDetail::with([
                'pembelianBarang',
                'stockBarangBatch.stockBarang.barang',
            ])->lockForUpdate()->findOrFail($request->id);

            $pembelian = $detail->pembelianBarang;

            // =====================================================================
            // PENENTUAN PERIODE
            // =====================================================================
            $tanggalTrx = Carbon::parse($pembelian->tanggal);
            $periodeAsal = $tanggalTrx->format('Y-m');
            $periodeSekarang = now()->format('Y-m');
            $isBulanLalu = $periodeAsal < $periodeSekarang;

            // Tanggal yang dipakai untuk SEMUA pencatatan laporan akibat koreksi
            $tanggalEfektif = $isBulanLalu ? now() : $tanggalTrx;

            if ($isBulanLalu) {
                // Batas waktu koreksi
                $selisihBulan = $tanggalTrx->copy()->startOfMonth()
                    ->diffInMonths(now()->startOfMonth());

                if ($selisihBulan > $maxBulanKebelakang) {
                    throw new \Exception(
                        "Pembelian lebih dari {$maxBulanKebelakang} bulan lalu tidak dapat dikoreksi."
                    );
                }

                // Koreksi lintas periode wajib PIN, toko, dan alasan
                if (! $request->filled('pin') || ! $request->filled('toko_id') || ! $request->filled('message')) {
                    throw new \Exception(
                        'Koreksi pembelian bulan lalu wajib mengisi PIN, toko_id, dan alasan (message).'
                    );
                }

                $pinCheck = PinCheck::validate($request->toko_id, $request->pin);
                if (! $pinCheck['status']) {
                    throw new \Exception($pinCheck['message']);
                }
            }

            $editedBatch = $detail->stockBarangBatch;
            $stockBarang = $editedBatch->stockBarang;

            $oldQty = $detail->qty;
            $oldHarga = $detail->harga_beli;
            $oldSubtotal = $oldQty * $oldHarga;

            $newQty = $request->qty;
            $newHarga = $request->harga_barang;
            $newSubtotal = $newQty * $newHarga;

            $deltaQty = $newQty - $oldQty;
            $deltaNilai = $newSubtotal - $oldSubtotal;

            $qtyKeluar = $editedBatch->qty_masuk - $editedBatch->qty_sisa;
            $qtySisa = $editedBatch->qty_sisa;

            if ($newQty < $qtyKeluar) {
                throw new \Exception("Qty tidak boleh kurang dari yang sudah keluar ({$qtyKeluar})");
            }

            if ($oldQty == $newQty && $oldHarga == $newHarga) {
                DB::rollBack();

                return $this->success(null, 200, 'Tidak ada perubahan data');
            }

            // =====================================================================
            // ADJUSTMENT RECORD (jejak audit)
            // =====================================================================
            $selisihHarga = $newHarga - $oldHarga;
            $nominalLabaRugi = $qtyKeluar * $selisihHarga;
            $nominalStok = $qtySisa * $selisihHarga;

            PembelianBarangDetailAdjustment::create([
                'toko_id' => $pembelian->toko_id,
                'pembelian_barang_id' => $pembelian->id,
                'pembelian_barang_detail_id' => $detail->id,
                'stock_barang_batch_id' => $editedBatch->id,
                'old_qty' => $oldQty,
                'new_qty' => $newQty,
                'old_harga' => $oldHarga,
                'new_harga' => $newHarga,
                'selisih_harga' => $selisihHarga,
                'nominal_laba_rugi' => $nominalLabaRugi,
                'nominal_stok' => $nominalStok,
                // kolom baru (butuh migration)
                'periode_asal' => $periodeAsal,
                'periode_koreksi' => $tanggalEfektif->format('Y-m'),
                'alasan' => $request->message,
                'created_by' => $request->user_id,
            ]);

            // =====================================================================
            // LABA RUGI (selisih HPP untuk barang yang sudah terjual)
            // Dicatat di periode efektif, BUKAN di periode asal.
            // =====================================================================
            if ($qtyKeluar > 0 && $selisihHarga != 0) {
                $labaNominal = abs($qtyKeluar * $selisihHarga);
                $tokoId = $pembelian->toko_id;
                $tahunEfektif = $tanggalEfektif->year;
                $bulanEfektif = $tanggalEfektif->month;

                // harga beli naik = beban bertambah (out); turun = beban berkurang (in)
                $isIn = $selisihHarga < 0;

                $labaRugi = LabaRugi::firstOrCreate(
                    ['toko_id' => $tokoId, 'tahun' => $tahunEfektif, 'bulan' => $bulanEfektif],
                    ['pendapatan' => 0, 'beban' => 0, 'laba_bersih' => 0]
                );

                if ($isIn) {
                    $labaRugi->pendapatan += $labaNominal;
                } else {
                    $labaRugi->beban += $labaNominal;
                }
                $labaRugi->laba_bersih = $labaRugi->pendapatan - $labaRugi->beban;
                $labaRugi->save();

                $labaRugiTahunan = LabaRugiTahunan::firstOrCreate(
                    ['toko_id' => $tokoId, 'tahun' => $tahunEfektif],
                    ['pendapatan' => 0, 'beban' => 0, 'laba_bersih' => 0]
                );

                if ($isIn) {
                    $labaRugiTahunan->pendapatan += $labaNominal;
                } else {
                    $labaRugiTahunan->beban += $labaNominal;
                }
                $labaRugiTahunan->laba_bersih = $labaRugiTahunan->pendapatan - $labaRugiTahunan->beban;
                $labaRugiTahunan->save();
            }

            // =====================================================================
            // UPDATE DETAIL & BATCH
            // =====================================================================
            $detail->update([
                'qty' => $newQty,
                'harga_beli' => $newHarga,
                'subtotal' => $newSubtotal,
            ]);

            $editedBatch->update([
                'qty_masuk' => $newQty,
                'qty_sisa' => $newQty - $qtyKeluar,
                'harga_beli' => $newHarga,
            ]);

            $stockBarang->update([
                'stok' => $stockBarang->stok + $deltaQty,
            ]);

            $pembelian->update([
                'qty' => $pembelian->qty + $deltaQty,
                'total' => $pembelian->total + $deltaNilai,
            ]);

            // =====================================================================
            // STOCK BULANAN (di periode efektif)
            // qty dan nilai bisa berbeda arah (qty naik, harga turun),
            // jadi tiap komponen diproses sendiri.
            // =====================================================================
            $jenisBarangId = $stockBarang->barang->jenis_barang_id ?? null;

            if ($jenisBarangId) {
                $tambahQty = max($deltaQty, 0);
                $tambahNilai = max($deltaNilai, 0);
                $kurangQty = max(-$deltaQty, 0);
                $kurangNilai = max(-$deltaNilai, 0);

                if ($tambahQty > 0 || $tambahNilai > 0) {
                    $stockBulananService->tambahStokMasuk(
                        tokoId: $pembelian->toko_id,
                        jenisBarangId: $jenisBarangId,
                        qty: $tambahQty,
                        nilaiAset: $tambahNilai,
                        tanggal: $tanggalEfektif
                    );
                }

                if ($kurangQty > 0 || $kurangNilai > 0) {
                    $stockBulananService->kurangiStokMasuk(
                        tokoId: $pembelian->toko_id,
                        jenisBarangId: $jenisBarangId,
                        qty: $kurangQty,
                        nilaiAset: $kurangNilai,
                        tanggal: $tanggalEfektif
                    );
                }
            }

            // Hitung ulang HPP (satu kali saja, menggantikan loop manual)
            HppGenerate::recalcHpp($stockBarang->id);

            // =====================================================================
            // KAS (cash)
            // =====================================================================
            if ($pembelian->tipe === 'cash' && $deltaNilai != 0) {
                // PENTING: service ini harus membuat mutasi BARU bertanggal
                // $tanggalEfektif (selisih saja), bukan mengubah mutasi lama.
                KasService::updatePembelianBarang(
                    pembelian: $pembelian,
                    deltaNominal: $deltaNilai,
                    userId: $request->user_id,
                );
            }

            // =====================================================================
            // HUTANG
            // =====================================================================
            if ($pembelian->tipe === 'hutang' && $deltaNilai != 0) {
                $hutang = Hutang::where('sumber_type', PembelianBarang::class)
                    ->where('sumber_id', $pembelian->id)
                    ->lockForUpdate()
                    ->first();

                if (! $hutang) {
                    throw new \Exception('Data hutang tidak ditemukan');
                }

                $totalDibayar = $hutang->nominal - $hutang->sisa;
                if ($totalDibayar > 0) {
                    throw new \Exception('Tidak bisa edit pembelian karena hutang sudah pernah dibayar');
                }

                $oldNominal = $hutang->nominal;
                $newNominal = $oldNominal + $deltaNilai;

                if ($newNominal < 0) {
                    throw new \Exception('Nominal hutang tidak valid');
                }

                $hutang->update([
                    'nominal' => $newNominal,
                    'sisa' => $hutang->sisa + $deltaNilai,
                ]);

                $firstDetail = PembelianBarangDetail::where('pembelian_barang_id', $pembelian->id)->first();
                $kasJenisBarang = $firstDetail && $firstDetail->barang
                    ? $firstDetail->barang->jenis_barang_id
                    : null;

                // Mutasi kas koreksi selalu di periode efektif
                $tanggalKas = $isBulanLalu ? $tanggalEfektif : $hutang->tanggal;
                $ketHutang = $hutang->hutangTipe->tipe ?? 'Hutang Lainnya';

                if ($deltaNilai > 0) {
                    KasService::neutralIN(
                        toko_id: $hutang->toko_id,
                        jenis_barang_id: $kasJenisBarang,
                        tipe_kas: 'kecil',
                        total_nominal: $deltaNilai,
                        item: 'hutang',
                        kategori: 'Hutang',
                        keterangan: $ketHutang,
                        sumber: $hutang,
                        tanggal: $tanggalKas
                    );

                    KasService::in(
                        toko_id: $hutang->toko_id,
                        jenis_barang_id: $kasJenisBarang,
                        tipe_kas: 'kecil',
                        total_nominal: $deltaNilai,
                        item: 'kecil',
                        kategori: 'Hutang',
                        keterangan: $ketHutang,
                        sumber: $hutang,
                        tanggal: $tanggalKas,
                        laba: false
                    );
                } else {
                    $absDelta = abs($deltaNilai);

                    KasService::neutralOUT(
                        toko_id: $hutang->toko_id,
                        jenis_barang_id: $kasJenisBarang,
                        tipe_kas: 'kecil',
                        total_nominal: $absDelta,
                        item: 'hutang',
                        kategori: 'Hutang',
                        keterangan: $ketHutang,
                        sumber: $hutang,
                        tanggal: $tanggalKas
                    );

                    KasService::out(
                        toko_id: $hutang->toko_id,
                        jenis_barang_id: $kasJenisBarang,
                        tipe_kas: 'kecil',
                        total_nominal: $absDelta,
                        item: 'kecil',
                        kategori: 'Hutang',
                        keterangan: $ketHutang,
                        sumber: $hutang,
                        tanggal: $tanggalKas,
                        laba: false
                    );
                }

                LogAktivitasGenerate::store(
                    logName: 'Hutang',
                    subjectType: Hutang::class,
                    subjectId: $hutang->id,
                    event: 'Update Data',
                    properties: [
                        'changes' => [
                            'old' => ['nominal' => $oldNominal],
                            'new' => ['nominal' => $newNominal],
                        ],
                    ],
                    description: "Update nominal hutang dari {$oldNominal} menjadi {$newNominal}",
                    userId: $request->user_id,
                    message: $isBulanLalu
                        ? "(Sistem) Koreksi lintas periode {$periodeAsal}: ".$request->message
                        : '(Sistem) Update hutang dari edit pembelian.'
                );
            }

            DB::commit();

            return $this->success(
                null,
                200,
                $isBulanLalu
                    ? "Koreksi berhasil. Selisih dicatat sebagai penyesuaian di periode {$tanggalEfektif->format('Y-m')}."
                    : 'Detail pembelian berhasil diperbarui'
            );
        } catch (\Throwable $e) {
            DB::rollBack();

            return $this->error(500, 'Gagal update detail pembelian', [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function deleteDetail(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:pembelian_barang_detail,id',
            'deleted_by' => 'required|integer|exists:users,id',
            'pin' => 'required',
            'toko_id' => 'required|integer|exists:toko,id',
            'message' => 'required|string',
        ]);

        $pinCheck = PinCheck::validate($request->toko_id, $request->pin);
        if (! $pinCheck['status']) {
            return $this->error(403, $pinCheck['message']);
        }

        DB::beginTransaction();

        try {
            $stockBulananService = app(\App\Services\StockBulananService::class);

            $detail = PembelianBarangDetail::with([
                'pembelianBarang',
                'stockBarangBatch.stockBarang',
                'barang',
            ])->lockForUpdate()->findOrFail($request->id);

            $pembelian = $detail->pembelianBarang;

            // 🔒 GUARD CLAUSE: KUNCI PEMBELIAN BULAN LALU
            $tanggalTrx = Carbon::parse($pembelian->tanggal);
            if ($tanggalTrx->format('Y-m') < Carbon::now()->format('Y-m')) {
                throw new \Exception('Detail Pembelian bulan lalu yang sudah tutup buku tidak dapat dihapus.');
            }

            $batch = $detail->stockBarangBatch;
            $stockBarang = $batch->stockBarang;

            $qty = $detail->qty;
            $nilai = $detail->subtotal;

            $qtyKeluar = $batch->qty_masuk - $batch->qty_sisa;
            if ($qtyKeluar > 0) {
                throw new \Exception("Tidak bisa hapus, Barang sudah terjual / keluar sebanyak {$qtyKeluar} qty");
            }

            if ($pembelian->tipe === 'hutang') {
                $hutang = Hutang::where('sumber_type', PembelianBarang::class)
                    ->where('sumber_id', $pembelian->id)
                    ->lockForUpdate()
                    ->first();

                if (! $hutang) {
                    throw new \Exception('Data hutang tidak ditemukan');
                }

                $totalDibayar = $hutang->nominal - $hutang->sisa;
                if ($totalDibayar > 0) {
                    throw new \Exception('Tidak bisa hapus karena hutang sudah pernah dibayar');
                }

                $oldNominal = $hutang->nominal;
                $newNominal = $oldNominal - $nilai;
                if ($newNominal < 0) {
                    throw new \Exception('Nominal hutang tidak valid');
                }

                $hutang->update([
                    'nominal' => $newNominal,
                    'sisa' => $hutang->sisa - $nilai,
                ]);

                $kasJenisBarang = $detail->barang ? $detail->barang->jenis_barang_id : null;

                KasService::neutralOUT(
                    toko_id: $hutang->toko_id,
                    jenis_barang_id: $kasJenisBarang,
                    tipe_kas: 'kecil',
                    total_nominal: $nilai,
                    item: 'hutang',
                    kategori: 'Hutang',
                    keterangan: $hutang->hutangTipe->tipe ?? 'Hutang Lainnya',
                    sumber: $hutang,
                    tanggal: $hutang->tanggal,
                );

                KasService::out(
                    toko_id: $hutang->toko_id,
                    jenis_barang_id: $kasJenisBarang,
                    tipe_kas: 'kecil',
                    total_nominal: $nilai,
                    item: 'kecil',
                    kategori: 'Hutang',
                    keterangan: $hutang->hutangTipe->tipe ?? 'Hutang Lainnya',
                    sumber: $hutang,
                    tanggal: $hutang->tanggal,
                    laba: false
                );

                LogAktivitasGenerate::store(
                    logName: 'Hutang',
                    subjectType: Hutang::class,
                    subjectId: $hutang->id,
                    event: 'Delete Detail Pembelian Barang',
                    properties: [
                        'changes' => [
                            'old' => ['nominal' => $oldNominal],
                            'new' => ['nominal' => $newNominal],
                        ],
                    ],
                    description: 'Pengurangan hutang karena hapus item pembelian',
                    userId: $request->deleted_by,
                    message: $request->message
                );
            }

            if ($pembelian->tipe === 'cash') {
                KasService::updatePembelianBarang(
                    pembelian: $pembelian,
                    deltaNominal: -$nilai,
                    userId: $request->deleted_by,
                    edit: false
                );
            }

            // =========================================================================
            // 🟢 PERBAIKAN: GUNAKAN kurangiStokMasuk (ROLLBACK_IN)
            // =========================================================================
            $jenisBarangId = $detail->barang->jenis_barang_id ?? null;
            if ($jenisBarangId) {
                $stockBulananService->kurangiStokMasuk(
                    tokoId: $pembelian->toko_id,
                    jenisBarangId: $jenisBarangId,
                    qty: $qty,
                    nilaiAset: $nilai,
                    tanggal: $pembelian->tanggal
                );
            }

            $stockBarangId = $batch->stock_barang_id;
            $batch->delete();

            $pembelian->update([
                'qty' => $pembelian->qty - $qty,
                'total' => $pembelian->total - $nilai,
            ]);

            $detail->delete();
            HppGenerate::recalcHpp($stockBarangId);

            DB::commit();

            return $this->success(null, 200, 'Detail pembelian berhasil dihapus');
        } catch (\Throwable $e) {
            DB::rollBack();

            return $this->error(500, $e->getMessage(), [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer|exists:pembelian_barang,id',
                'deleted_by' => 'required|integer|exists:users,id',
                'pin' => 'required',
                'toko_id' => 'required|integer|exists:toko,id',
                'message' => 'required|string',
            ]);

            $pinCheck = PinCheck::validate($validated['toko_id'], $validated['pin']);
            if (! $pinCheck['status']) {
                return $this->error(403, $pinCheck['message']);
            }

            DB::beginTransaction();
            $stockBulananService = app(\App\Services\StockBulananService::class);

            $pembelian = PembelianBarang::lockForUpdate()->findOrFail($validated['id']);

            // 🔒 GUARD CLAUSE: KUNCI PEMBELIAN BULAN LALU
            $tanggalTrx = Carbon::parse($pembelian->tanggal);
            if ($tanggalTrx->format('Y-m') < Carbon::now()->format('Y-m')) {
                throw new \Exception('Pembelian barang bulan lalu yang telah tutup buku tidak dapat dihapus.');
            }

            if ($pembelian->status == 'progress') {
                $tempDetails = PembelianBarangDetailTemp::where('pembelian_barang_id', $pembelian->id)->get();
                foreach ($tempDetails as $temp) {
                    $stockBarang = StockBarang::where('barang_id', $temp->barang_id)
                        ->where('toko_group_id', $pembelian->toko_group_id)
                        ->first();

                    if ($stockBarang) {
                        $stockBarang->update([
                            'hpp_awal' => 0,
                            'hpp_baru' => 0,
                        ]);
                    }
                    $temp->delete();
                }

                $pembelian->delete();
                DB::commit();

                return $this->success(null, 200, 'Draft pembelian berhasil dihapus');
            }

            $details = PembelianBarangDetail::with('barang')
                ->where('pembelian_barang_id', $pembelian->id)
                ->lockForUpdate()
                ->get();

            foreach ($details as $detail) {
                $batch = StockBarangBatch::find($detail->stock_barang_batch_id);
                if ($batch && $batch->qty_sisa != $batch->qty_masuk) {
                    DB::rollBack();

                    return $this->error(400, 'Tidak bisa hapus pembelian. Ada stok yang sudah terjual.');
                }
            }

            // =========================================================================
            // 🟢 PERBAIKAN: GUNAKAN kurangiStokMasuk (ROLLBACK_IN)
            // =========================================================================
            $grouped = $details->groupBy(fn ($d) => $d->barang->jenis_barang_id ?? null);

            foreach ($grouped as $jenisId => $rows) {
                if ($jenisId) {
                    $totalQty = $rows->sum('qty');
                    $totalNilai = $rows->sum('subtotal');

                    $stockBulananService->kurangiStokMasuk(
                        tokoId: $pembelian->toko_id,
                        jenisBarangId: $jenisId,
                        qty: $totalQty,
                        nilaiAset: $totalNilai,
                        tanggal: $pembelian->tanggal
                    );
                }
            }

            foreach ($details as $detail) {
                $batch = StockBarangBatch::find($detail->stock_barang_batch_id);
                if ($batch) {
                    $stockBarangId = $batch->stock_barang_id;
                    $batch->delete();
                    HppGenerate::recalcHpp($stockBarangId);
                }
                $detail->delete();
            }

            if ($pembelian->tipe == 'cash') {
                KasService::delete(
                    $pembelian->kas_id,
                    $pembelian->id,
                    PembelianBarang::class,
                    $pembelian->tanggal,
                    false
                );
            } elseif ($pembelian->tipe == 'hutang') {
                $hutang = Hutang::where('sumber_type', PembelianBarang::class)
                    ->where('sumber_id', $pembelian->id)
                    ->first();

                if ($hutang) {
                    KasService::delete(
                        $hutang->kas_id,
                        $hutang->id,
                        Hutang::class,
                        $hutang->tanggal,
                        false,
                        false
                    );
                    $hutang->delete();
                }
            }

            $pembelian->delete();
            DB::commit();

            return $this->success(null, 200, 'Pembelian berhasil dihapus & stok dikembalikan');
        } catch (\Throwable $e) {
            DB::rollBack();

            return $this->error(500, 'Gagal menghapus data', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
