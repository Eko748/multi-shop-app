<?php

namespace App\Http\Controllers\Distribusi;

use App\Helpers\AssetGenerate;
use App\Helpers\TextGenerate;
use App\Http\Controllers\Controller;
use App\Models\Hutang;
use App\Models\JenisBarang;
use App\Models\Kas;
use App\Models\PengirimanBarang;
use App\Models\PengirimanBarangDetail;
use App\Models\PengirimanBarangDetailTemp;
use App\Models\Piutang;
use App\Models\StockBarang;
use App\Models\StockBarangBatch;
use App\Models\StockBarangBermasalah;
use App\Models\Toko;
use App\Services\Distribusi\PengirimanBarangService;
use App\Services\KasService;
use App\Services\StockBulananService;
use App\Traits\ApiResponse;
use App\Traits\HasFilter;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengirimanBarangController extends Controller
{
    use ApiResponse, HasFilter;

    private array $menu = [];

    protected $service;

    public function __construct(PengirimanBarangService $service)
    {
        $this->menu;
        $this->title = [
            'Pengiriman Barang',
            'Tambah Data',
            'Detail Data',
            'Edit Data',
            'Reture Data',
        ];
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $menu = [$this->title[0], $this->label[1]];

        return view('transaksi.pengirimanbarang.index', compact('menu'));
    }

    public function get(Request $request)
    {
        try {
            $meta['orderBy'] = $request->ascending ? 'asc' : 'desc';
            $meta['limit'] = $request->has('limit') && $request->limit <= 30 ? $request->limit : 30;

            $id_toko = $request->input('toko_id');

            $query = PengirimanBarang::query()
                ->select('pengiriman_barang.*')
                ->selectRaw("
                    CASE
                        WHEN status = 'pending'
                            THEN (SELECT COALESCE(SUM(qty_send), 0)
                                FROM pengiriman_barang_detail_temp
                                WHERE pengiriman_barang_id = pengiriman_barang.id)
                        ELSE (SELECT COALESCE(SUM(qty_send), 0)
                            FROM pengiriman_barang_detail
                            WHERE pengiriman_barang_id = pengiriman_barang.id)
                    END AS qty_total
                ");

            // PERBAIKAN: Hanya filter toko jika toko_id ADA, tidak kosong, dan BUKAN 'all' / '1' (Super Admin / Pusat)
            if (! empty($id_toko) && $id_toko !== 'all' && $id_toko != 1) {
                $query->where(function ($q) use ($id_toko) {
                    $q->where('toko_asal_id', $id_toko)
                        ->orWhere(function ($r) use ($id_toko) {
                            $r->where('toko_tujuan_id', $id_toko)
                                ->where('status', '!=', 'pending');
                        });
                });
            }

            $query->orderByRaw("
                CASE
                    WHEN status = 'pending' THEN 0
                    WHEN status = 'progress' THEN 1
                    WHEN status = 'success' THEN 2
                    ELSE 3
                END
            ")
                ->orderBy('created_at', $meta['orderBy']);

            if (! empty($request['search'])) {
                $searchTerm = trim($request['search']);

                $query->where(function ($q) use ($searchTerm) {
                    $q->where('no_resi', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('ekspedisi', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('status', 'LIKE', "%{$searchTerm}%");

                    $q->orWhereHas('tokoAsal', function ($subquery) use ($searchTerm) {
                        $subquery->where('nama', 'LIKE', "%{$searchTerm}%");
                    });

                    $q->orWhereHas('tokoTujuan', function ($subquery) use ($searchTerm) {
                        $subquery->where('nama', 'LIKE', "%{$searchTerm}%");
                    });

                    $q->orWhereHas('sender', function ($subquery) use ($searchTerm) {
                        $subquery->where('nama', 'LIKE', "%{$searchTerm}%");
                    });

                    // PENCARIAN BERTINGKAT: PengirimanBarang -> pengirimanBarangDetail -> barang
                    $q->orWhereHas('pengirimanBarangDetail.barang', function ($subquery) use ($searchTerm) {
                        $subquery->where('nama', 'LIKE', "%{$searchTerm}%");
                    });
                });
            }

            if ($request->has('startDate') && $request->has('endDate')) {
                $startDate = $request->input('startDate');
                $endDate = $request->input('endDate');

                $query->whereBetween('tgl_kirim', [$startDate, $endDate]);
            }

            $data = $query->paginate($meta['limit']);

            $paginationMeta = [
                'total' => $data->total(),
                'per_page' => $data->perPage(),
                'current_page' => $data->currentPage(),
                'total_pages' => $data->lastPage(),
            ];

            $data = [
                'data' => $data->items(),
                'meta' => $paginationMeta,
            ];

            if (empty($data['data'])) {
                return response()->json([
                    'status_code' => 400,
                    'errors' => true,
                    'message' => 'Tidak ada data',
                ], 400);
            }

            $mappedData = collect($data['data'])->map(function ($item) {
                $tokoTujuan = optional($item->tokoTujuan);

                return [
                    'id' => $item['id'],
                    'no_resi' => $item->no_resi,
                    'ekspedisi' => $item->ekspedisi,
                    'toko_asal' => optional($item->tokoAsal)->nama,
                    'toko_asal_id' => $item->toko_asal_id,
                    'nama_pengirim' => optional($item->sender)->nama,
                    'toko_tujuan' => $tokoTujuan->nama,
                    'toko_tujuan_nama' => $tokoTujuan->nama
                        ? "{$tokoTujuan->singkatan} - {$tokoTujuan->wilayah}"
                        : null,
                    'toko_tujuan_id' => $item->toko_tujuan_id ?? null,
                    'status' => match ($item->status) {
                        'success' => 'Sukses',
                        'progress' => 'Progress',
                        'pending' => 'Pending',
                        'failed' => 'Gagal',
                        default => $item->status,
                    },
                    'tgl_kirim' => $item->send_at ? $item->send_at->format('d-m-Y H:i:s') : null,
                    'tgl_terima' => $item->verified_at ? $item->verified_at->format('d-m-Y H:i:s') : null,
                    'total_item' => $item->qty_total,
                    'toko_group_id' => $item->toko_group_id ?? null,
                    'toko_group_nama' => $item->tokoGroup->nama ?? null,
                ];
            });

            return response()->json([
                'data' => $mappedData,
                'status_code' => 200,
                'errors' => false,
                'message' => 'Sukses',
                'pagination' => $data['meta'],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status_code' => 500,
                'errors' => true,
                'message' => 'Terjadi kesalahan pada server',
                'debug_message' => $e->getMessage(),
            ], 500);
        }
    }

    public function detail(Request $request)
    {
        try {
            $all = $request->input('all');
            $limit = 30;
            if ($all == true) {
                $limit = 1000;
            }
            $filter = $this->makeFilter(
                $request,
                $limit,
                [
                    'id' => $request->input('id'),
                    'toko_id' => $request->input('toko_id'),
                ]
            );
            $data = $this->service->getDetail($filter);

            return $this->success($data['data'], 200, 'Berhasil', $data['pagination']);
        } catch (Exception $e) {
            return $this->error(500, "Gagal mengambil data {$this->title[0]}", [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function temporary(Request $request)
    {
        try {
            $filter = $this->makeFilter(
                $request,
                30,
                [
                    'id' => $request->input('id'),
                    'toko_id' => $request->input('toko_id'),
                ]
            );
            $data = $this->service->getTemporary($filter);

            return $this->success($data['data'], 200, 'Berhasil', $data['pagination']);
        } catch (Exception $e) {
            return $this->error(500, "Gagal mengambil data {$this->title[0]}", [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function deleteTemporary(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer',
            ]);

            $deleted = $this->service->deleteTemporary($validated['id']);

            if (! $deleted) {
                return $this->error(404, 'Data not found');
            }

            return $this->success(null, 200, 'Data berhasil dihapus');
        } catch (ValidationException $e) {
            return $this->error(422, 'Validation Error', $e->errors());
        } catch (Exception $e) {
            return $this->error(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer',
            ]);

            $deleted = $this->service->delete($validated['id']);

            if (! $deleted) {
                return $this->error(404, 'Data not found');
            }

            return $this->success(null, 200, 'Data berhasil dihapus');
        } catch (ValidationException $e) {
            return $this->error(422, 'Validation Error', $e->errors());
        } catch (Exception $e) {
            return $this->error(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function progress(Request $request)
    {
        $pb = PengirimanBarang::with([
            'tokoAsal:id,nama',
            'tokoTujuan:id,nama',
            'sender:id,nama',
            'pengirimanBarangDetail.barang:id,nama,barcode,qrcode',
            'pengirimanBarangDetail.batch:id,parent_id,qty_sisa,harga_beli',
        ])
            ->select('id', 'toko_asal_id', 'toko_tujuan_id', 'status', 'no_resi', 'ekspedisi', 'send_by', 'send_at')
            ->where('id', $request->id)
            ->first();

        if (! $pb) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $data = [
            'id' => $pb->id,
            'no_resi' => $pb->no_resi,
            'ekspedisi' => $pb->ekspedisi,
            'status' => $pb->status,
            'send_at' => $pb->send_at,
            'toko_asal' => [
                'id' => $pb->tokoAsal->id,
                'nama' => $pb->tokoAsal->nama,
            ],
            'toko_tujuan' => [
                'id' => $pb->tokoTujuan->id,
                'nama' => $pb->tokoTujuan->nama,
            ],
            'sender' => [
                'id' => $pb->sender->id,
                'nama' => $pb->sender->nama,
            ],
            'details' => $pb->pengirimanBarangDetail->map(function ($d) {
                $img = AssetGenerate::build("qrcodes/barang/{$d->barang->qrcode}.png");
                $barang = TextGenerate::smartTail($d->barang->nama);

                return [
                    'id' => $d->id,
                    'barang' => [
                        'id' => $d->barang->id,
                        'nama' => $barang,
                        'barcode' => $d->barang->barcode,
                    ],
                    'qty_send' => $d->qty_send,
                    'qty_verified' => $d->qty_verified,
                    'batch' => [
                        'id' => $d->batch->id,
                        'qrcode' => $d->batch->qrcode,
                        'path' => "qrcodes/barang/{$d->barang->qrcode}.png",
                        'qty_sisa' => $d->batch->qty_sisa,
                        'harga_beli' => $d->batch->harga_beli,
                    ],
                    'format_harga_beli' => 'Rp '.number_format($d->batch->harga_beli, 0, ',', '.'),
                    'text' => "
                        <div style='display: flex; align-items: center; gap: 8px;' class='p-1'>
                            <img src='{$img}' width='28' height='28' style='border-radius: 3px;'>

                            <div style='display: flex; flex-direction: column; line-height: 1.2;'>
                                <span style='font-weight: 550; font-size: 12px;'>{$barang}</span>
                                <small class='text-dark'>
                                    Stok: {$d->qty_send}
                                </small>
                            </div>
                        </div>
                    ",
                ];
            }),
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function post(Request $request, StockBulananService $stockBulananService)
    {
        $request->validate([
            'pengiriman_barang_id' => 'nullable|integer',
            'toko_asal_id' => 'required|integer',
            'toko_tujuan_id' => 'required|integer|different:toko_asal_id',
            'toko_group_id' => 'required|integer',
            'no_resi' => 'required|string',
            'ekspedisi' => 'required|string',
            'send_by' => 'required|integer',
            'send_at' => 'required|date',
            'details' => 'required|array|min:1',
            'details.*.barang_id' => 'required|integer',
            'details.*.stock_barang_batch_id' => 'required|integer',
            'details.*.qty_send' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $tanggalSendNew = $request->send_at;

            // ===============================
            // 🔥 MODE UPDATE (ROLLBACK STOK LAMA)
            // ===============================
            if ($request->pengiriman_barang_id) {

                $pengiriman = PengirimanBarang::lockForUpdate()
                    ->findOrFail($request->pengiriman_barang_id);

                // 1. GUARD CLAUSE: CEK JIKA TRANSAKSI DIBUAT BULAN LALU
                $tanggalSendAsli = \Carbon\Carbon::parse($pengiriman->send_at);
                $now = \Carbon\Carbon::now();

                if ($tanggalSendAsli->format('Y-m') < $now->format('Y-m')) {
                    throw new \Exception('Pengiriman barang dari bulan lalu yang telah tutup buku tidak dapat di-edit/direvisi.');
                }

                // Ambil detail lama untuk restore stok & rekap
                $oldDetails = PengirimanBarangDetail::where('pengiriman_barang_id', $pengiriman->id)->get();

                foreach ($oldDetails as $old) {
                    $oldBatch = StockBarangBatch::lockForUpdate()->find($old->stock_barang_batch_id);
                    if ($oldBatch) {
                        // Restore stok batch & master stok
                        $oldBatch->qty_sisa += $old->qty_send;
                        $oldBatch->save();

                        $oldStock = $oldBatch->stockBarang;
                        if ($oldStock) {
                            $oldStock->stok += $old->qty_send;
                            $oldStock->save();

                            // 🟢 ROLLBACK STOK KELUAR BULANAN (Toko Asal)
                            $jenisId = $oldStock->barang->jenis_barang_id ?? null;
                            if ($jenisId) {
                                $nilaiAsetOld = $old->qty_send * $oldBatch->harga_beli;

                                // PERBAIKAN: Pakai $tanggalSendAsli (tanggal pengiriman lama di DB), BUKAN $request->send_at
                                $stockBulananService->rollbackStokKeluar(
                                    $pengiriman->toko_asal_id,
                                    $jenisId,
                                    $old->qty_send,
                                    $nilaiAsetOld,
                                    $tanggalSendAsli->toDateString()
                                );
                            }
                        }
                    }
                }

                // Update header
                $pengiriman->update([
                    'toko_asal_id' => $request->toko_asal_id,
                    'toko_tujuan_id' => $request->toko_tujuan_id,
                    'toko_group_id' => $request->toko_group_id,
                    'no_resi' => $request->no_resi,
                    'ekspedisi' => $request->ekspedisi,
                    'send_by' => $request->send_by,
                    'send_at' => $request->send_at,
                    'status' => 'progress',
                ]);

                PengirimanBarangDetailTemp::where('pengiriman_barang_id', $pengiriman->id)->lockForUpdate()->delete();
                PengirimanBarangDetail::where('pengiriman_barang_id', $pengiriman->id)->delete();
            }
            // ===============================
            // 🔥 MODE CREATE
            // ===============================
            else {
                $pengiriman = PengirimanBarang::create([
                    'toko_asal_id' => $request->toko_asal_id,
                    'toko_tujuan_id' => $request->toko_tujuan_id,
                    'toko_group_id' => $request->toko_group_id,
                    'no_resi' => $request->no_resi,
                    'ekspedisi' => $request->ekspedisi,
                    'send_by' => $request->send_by,
                    'send_at' => $request->send_at,
                    'status' => 'progress',
                ]);
            }

            // ===============================
            // 🔥 PROCESS DETAIL BARU
            // ===============================
            foreach ($request->details as $row) {

                $batchOrigin = StockBarangBatch::lockForUpdate()
                    ->where('id', $row['stock_barang_batch_id'])
                    ->where('toko_id', $request->toko_asal_id)
                    ->first();

                if (! $batchOrigin) {
                    throw new \Exception('Batch asal tidak ditemukan');
                }

                if ($batchOrigin->qty_sisa < $row['qty_send']) {
                    throw new \Exception('Stok batch asal tidak mencukupi');
                }

                $batchOrigin->qty_sisa -= $row['qty_send'];
                $batchOrigin->save();

                $stockOrigin = $batchOrigin->stockBarang;

                if (! $stockOrigin) {
                    throw new \Exception('Data stok toko asal tidak ditemukan');
                }

                if ($stockOrigin->stok < $row['qty_send']) {
                    throw new \Exception('Stok toko asal tidak mencukupi');
                }

                $stockOrigin->stok -= $row['qty_send'];
                $stockOrigin->save();

                // 🔴 TAMBAH STOK KELUAR BULANAN (Toko Asal)
                $jenisId = $stockOrigin->barang->jenis_barang_id ?? null;
                if (! $jenisId) {
                    throw new \Exception('Jenis barang tidak ditemukan');
                }

                $nilaiAsetNew = $row['qty_send'] * $batchOrigin->harga_beli;

                $stockBulananService->tambahStokKeluar(
                    $request->toko_asal_id,
                    $jenisId,
                    $row['qty_send'],
                    $nilaiAsetNew,
                    $tanggalSendNew
                );

                PengirimanBarangDetail::create([
                    'pengiriman_barang_id' => $pengiriman->id,
                    'barang_id' => $row['barang_id'],
                    'stock_barang_batch_id' => $row['stock_barang_batch_id'],
                    'qty_send' => $row['qty_send'],
                    'qty_verified' => 0,
                ]);
            }

            DB::commit();

            return $this->success($pengiriman, 200, 'Data berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();

            return $this->error(500, $e->getMessage());
        }
    }

    public function draft(Request $request)
    {
        $request->validate([
            'pengiriman_barang_id' => 'nullable|integer',
            'toko_asal_id' => 'required|integer',
            'toko_tujuan_id' => 'required|integer|different:toko_asal_id',
            'toko_group_id' => 'required|integer',
            'no_resi' => 'required|string',
            'ekspedisi' => 'required|string',
            'send_by' => 'required|integer',
            'send_at' => 'required|date',
            'details' => 'required|array|min:1',
            'details.*.barang_id' => 'required|integer',
            'details.*.stock_barang_batch_id' => 'required|integer',
            'details.*.qty_send' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {

            // ======================
            // HEADER
            // ======================
            if (! $request->pengiriman_barang_id) {

                $pengiriman = PengirimanBarang::create([
                    'toko_asal_id' => $request->toko_asal_id,
                    'toko_tujuan_id' => $request->toko_tujuan_id,
                    'toko_group_id' => $request->toko_group_id,
                    'no_resi' => $request->no_resi,
                    'ekspedisi' => $request->ekspedisi,
                    'send_by' => $request->send_by,
                    'send_at' => $request->send_at,
                    'status' => 'pending',
                ]);
            } else {

                $pengiriman = PengirimanBarang::findOrFail($request->pengiriman_barang_id);

                $pengiriman->update([
                    'toko_asal_id' => $request->toko_asal_id,
                    'toko_tujuan_id' => $request->toko_tujuan_id,
                    'toko_group_id' => $request->toko_group_id,
                    'no_resi' => $request->no_resi,
                    'ekspedisi' => $request->ekspedisi,
                    'send_by' => $request->send_by,
                    'send_at' => $request->send_at,
                ]);
            }

            // ======================
            // SYNC DETAIL TEMP
            // ======================

            $existingDetails = PengirimanBarangDetailTemp::where(
                'pengiriman_barang_id',
                $pengiriman->id
            )->get();

            $existingMap = [];

            foreach ($existingDetails as $item) {
                $key = $item->barang_id.'_'.$item->stock_barang_batch_id;
                $existingMap[$key] = $item;
            }

            $requestKeys = [];

            foreach ($request->details as $row) {

                $key = $row['barang_id'].'_'.$row['stock_barang_batch_id'];
                $requestKeys[] = $key;

                if (isset($existingMap[$key])) {

                    // ✅ Update jika sudah ada
                    $existingMap[$key]->update([
                        'qty_send' => $row['qty_send'],
                    ]);
                } else {

                    // ✅ Insert jika belum ada
                    PengirimanBarangDetailTemp::create([
                        'pengiriman_barang_id' => $pengiriman->id,
                        'barang_id' => $row['barang_id'],
                        'stock_barang_batch_id' => $row['stock_barang_batch_id'],
                        'qty_send' => $row['qty_send'],
                        'qty_verified' => 0,
                    ]);
                }
            }

            // ======================
            // HAPUS YANG TIDAK ADA DI REQUEST
            // ======================

            foreach ($existingMap as $key => $item) {
                if (! in_array($key, $requestKeys)) {
                    $item->delete();
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Draft pengiriman tersimpan',
                'pengiriman_barang_id' => $pengiriman->id,
                'status' => 'pending',
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function getDetailTemp($pengirimanBarangId)
    {
        $header = PengirimanBarang::find($pengirimanBarangId);

        if (! $header || $header->status !== 'pending') {
            return response()->json([
                'message' => 'Draft tidak ditemukan',
            ], 404);
        }

        $details = PengirimanBarangDetailTemp::where('pengiriman_barang_id', $pengirimanBarangId)
            ->with(['barang', 'batch'])
            ->get();

        return response()->json([
            'header' => $header,
            'details' => $details,
        ]);
    }

    public function verify(Request $request, StockBulananService $stockBulananService)
    {
        $request->validate([
            'details' => 'required|array|min:1',
            'details.*.id' => 'required|integer|distinct',
            'details.*.qty_verified' => 'required|integer|min:0',
            'details.*.qty_problem' => 'required|integer|min:0',
            'verified_by' => 'required|integer',
            'tipe_kas' => 'nullable|in:kecil,besar',
        ]);

        DB::beginTransaction();

        try {
            $firstRow = $request->details[0];
            $findDetail = PengirimanBarangDetail::find($firstRow['id']);

            if (! $findDetail) {
                throw new \Exception('Detail pengiriman tidak ditemukan di sistem');
            }

            $pb = PengirimanBarang::where('id', $findDetail->pengiriman_barang_id)
                ->lockForUpdate()
                ->first();

            if (! $pb) {
                throw new \Exception('Data induk pengiriman tidak ditemukan');
            }

            if ($pb->status !== 'progress') {
                throw new \Exception('Pengiriman tidak dalam status progress atau sudah diverifikasi');
            }

            $tokoGroupId = $pb->toko_group_id;
            if (! $tokoGroupId) {
                throw new \Exception('Data toko_group_id pada transaksi pengiriman ini kosong');
            }

            $tokoAsal = Toko::find($pb->toko_asal_id);
            $tokoTujuan = Toko::find($pb->toko_tujuan_id);

            if (! $tokoAsal || ! $tokoTujuan) {
                throw new \Exception('Data Master Toko Asal/Tujuan tidak ditemukan');
            }

            // ✅ Semua detail pengiriman wajib diverifikasi (stok asal sudah terpotong di post())
            $semuaDetailId = PengirimanBarangDetail::where('pengiriman_barang_id', $pb->id)
                ->pluck('id')->all();
            $dikirimId = collect($request->details)->pluck('id')->all();

            if (! empty(array_diff($semuaDetailId, $dikirimId)) || ! empty(array_diff($dikirimId, $semuaDetailId))) {
                throw new \Exception('Detail verifikasi tidak sesuai dengan detail pengiriman');
            }

            // ✅ tipe_kas ditentukan SEKALI, dan cabang wajib pakai kas 'kecil' agar terbaca di Neraca cabang
            $isCabangTujuan = ! empty($tokoTujuan->parent_id);
            $tipeKasTujuan = $isCabangTujuan ? 'kecil' : ($request->tipe_kas ?? 'kecil');
            $tipeKasAsal = 'kecil'; // sesuaikan jika aturan bisnis berbeda

            $hutangGrouped = [];
            $kasMampuGrouped = [];
            $saldoTersisa = [];   // saldo kas tujuan per jenis barang, dikurangi berjalan
            $namaJenis = [];
            $waktuVerifikasi = now();

            $detailMap = PengirimanBarangDetail::with('barang')
                ->where('pengiriman_barang_id', $pb->id)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($request->details as $row) {
                $detail = $detailMap->get($row['id']);
                if (! $detail) {
                    throw new \Exception("Detail ID {$row['id']} bukan bagian dari pengiriman ini");
                }

                $qtyVerified = (int) $row['qty_verified'];
                $qtyProblem = (int) $row['qty_problem'];

                // ✅ Validasi qty
                if ($qtyVerified + $qtyProblem > $detail->qty_send) {
                    throw new \Exception("Qty verifikasi + bermasalah melebihi qty kirim untuk detail ID {$detail->id}");
                }

                $detail->qty_verified = $qtyVerified;
                $detail->save();

                $jenisBarangId = $detail->barang->jenis_barang_id ?? null;
                if (! $jenisBarangId) {
                    throw new \Exception("Jenis barang tidak ditemukan untuk detail ID {$detail->id}");
                }

                if ($qtyVerified > 0) {
                    $batchOrigin = StockBarangBatch::where('id', $detail->stock_barang_batch_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $batchOrigin) {
                        throw new \Exception("Batch asal dengan ID {$detail->stock_barang_batch_id} tidak ditemukan");
                    }

                    $hargaBeliMurni = (float) $batchOrigin->harga_beli; // harga batch, BUKAN HPP

                    $stockDestination = StockBarang::lockForUpdate()->firstOrCreate(
                        ['toko_group_id' => $tokoGroupId, 'barang_id' => $detail->barang_id],
                        ['stok' => 0, 'hpp_awal' => $hargaBeliMurni, 'hpp_baru' => $hargaBeliMurni]
                    );

                    $stokLama = $stockDestination->stok;
                    $hppLama = $stockDestination->hpp_baru;
                    $totalStokBaru = $stokLama + $qtyVerified;

                    $hppBaru = $totalStokBaru > 0
                        ? (($stokLama * $hppLama) + ($qtyVerified * $hargaBeliMurni)) / $totalStokBaru
                        : $hargaBeliMurni;

                    $stockDestination->hpp_awal = $hppLama;
                    $stockDestination->hpp_baru = $hppBaru;
                    $stockDestination->stok = $totalStokBaru;
                    $stockDestination->save();

                    StockBarangBatch::create([
                        'stock_barang_id' => $stockDestination->id,
                        'parent_id' => $batchOrigin->id,
                        'supplier_id' => $batchOrigin->supplier_id,
                        'toko_id' => $pb->toko_tujuan_id,
                        'qty_masuk' => $qtyVerified,
                        'qty_sisa' => $qtyVerified,
                        'harga_beli' => $hargaBeliMurni,
                        'hpp_awal' => $hppLama,
                        'hpp_baru' => $hppBaru,
                        'sumber_type' => PengirimanBarangDetail::class,
                        'sumber_id' => $detail->id,
                    ]);

                    $totalBiaya = round($qtyVerified * $hargaBeliMurni, 2);

                    $stockBulananService->tambahStokMasuk(
                        $pb->toko_tujuan_id,
                        $jenisBarangId,
                        $qtyVerified,
                        $totalBiaya,
                        $waktuVerifikasi->toDateString()
                    );

                    // ✅ Saldo kas tujuan di-lock sekali per jenis, lalu dikurangi berjalan
                    if (! array_key_exists($jenisBarangId, $saldoTersisa)) {
                        $kasTujuanCek = Kas::where('toko_id', $pb->toko_tujuan_id)
                            ->where('jenis_barang_id', $jenisBarangId)
                            ->where('tipe_kas', $tipeKasTujuan)
                            ->lockForUpdate()
                            ->first();

                        $saldoTersisa[$jenisBarangId] = $kasTujuanCek ? (float) $kasTujuanCek->saldo : 0.0;
                    }

                    $kasMampu = round(min($saldoTersisa[$jenisBarangId], $totalBiaya), 2);
                    $saldoTersisa[$jenisBarangId] -= $kasMampu;
                    $sisaHutang = round($totalBiaya - $kasMampu, 2);

                    if ($kasMampu > 0) {
                        $kasMampuGrouped[$jenisBarangId] = ($kasMampuGrouped[$jenisBarangId] ?? 0) + $kasMampu;
                    }
                    if ($sisaHutang > 0) {
                        $hutangGrouped[$jenisBarangId] = ($hutangGrouped[$jenisBarangId] ?? 0) + $sisaHutang;
                    }

                    $this->recalcHPPGlobal($stockDestination->fresh());
                }

                if ($qtyProblem > 0) {
                    $batchOriginForProblem = $batchOrigin ?? StockBarangBatch::find($detail->stock_barang_batch_id);
                    $nilaiHilang = round($qtyProblem * (float) ($batchOriginForProblem->harga_beli ?? 0), 2);

                    StockBarangBermasalah::create([
                        'stock_barang_batch_id' => $detail->stock_barang_batch_id,
                        'status' => 'hilang',
                        'qty' => $qtyProblem,
                        'toko_id' => $pb->toko_asal_id,
                        'created_at' => $waktuVerifikasi,
                        'updated_at' => $waktuVerifikasi,
                    ]);

                    if ($nilaiHilang > 0) {
                        KasService::updateLabaRugi(
                            tokoId: $pb->toko_asal_id,
                            tahun: (int) $waktuVerifikasi->year,
                            bulan: (int) $waktuVerifikasi->month,
                            tipe: 'out',
                            nominal: $nilaiHilang
                        );
                    }
                }
            }

            // ===== Nama jenis barang (sekali query, aman dari null) =====
            $jenisIds = array_unique(array_merge(array_keys($kasMampuGrouped), array_keys($hutangGrouped)));
            $namaJenis = JenisBarang::whereIn('id', $jenisIds)->pluck('nama_jenis_barang', 'id')->all();

            // ===== KAS: pembayaran langsung dari kas tujuan =====
            foreach ($kasMampuGrouped as $jenisBarangId => $totalKasMampu) {
                $nama = $namaJenis[$jenisBarangId] ?? 'Umum';

                KasService::out(
                    toko_id: $pb->toko_tujuan_id,
                    jenis_barang_id: $jenisBarangId,
                    tipe_kas: $tipeKasTujuan,
                    total_nominal: $totalKasMampu,
                    item: $tipeKasTujuan,
                    kategori: 'Pengiriman Barang',
                    keterangan: "{$nama} dari Toko {$tokoAsal->singkatan}",
                    sumber: $pb,
                    tanggal: $waktuVerifikasi,
                    laba: false
                );

                KasService::in(
                    toko_id: $pb->toko_asal_id,
                    jenis_barang_id: $jenisBarangId,
                    tipe_kas: $tipeKasAsal,
                    total_nominal: $totalKasMampu,
                    item: $tipeKasAsal,
                    kategori: 'Pengiriman Barang',
                    keterangan: "{$nama} ke Toko {$tokoTujuan->singkatan}",
                    sumber: $pb,
                    tanggal: $waktuVerifikasi,
                    laba: false
                );
            }

            // ===== HUTANG & PIUTANG =====
            foreach ($hutangGrouped as $jenisBarangId => $totalHutang) {
                $nama = $namaJenis[$jenisBarangId] ?? 'Umum';

                // ✅ kas asal memakai tipe yang SAMA dengan yang dipakai di mutasi kas
                $kasAsal = Kas::firstOrCreate(
                    ['toko_id' => $pb->toko_asal_id, 'jenis_barang_id' => $jenisBarangId, 'tipe_kas' => $tipeKasAsal],
                    ['saldo_awal' => 0, 'saldo' => 0]
                );
                $kasTujuan = Kas::firstOrCreate(
                    ['toko_id' => $pb->toko_tujuan_id, 'jenis_barang_id' => $jenisBarangId, 'tipe_kas' => $tipeKasTujuan],
                    ['saldo_awal' => 0, 'saldo' => 0]
                );

                $hutangModel = Hutang::create([
                    'kas_id' => $kasTujuan->id,
                    'toko_id' => $pb->toko_tujuan_id,
                    'hutang_tipe_id' => 2,
                    'nominal' => $totalHutang,
                    'sisa' => $totalHutang,
                    'tanggal' => $waktuVerifikasi,
                    'keterangan' => "Hutang barang {$nama} dari {$tokoAsal->nama}",
                    'status' => '0',
                    'jangka' => 'pendek',
                    'sumber_id' => $pb->id,
                    'sumber_type' => PengirimanBarang::class,
                    'created_by' => $request->verified_by,
                ]);

                $piutangModel = Piutang::create([
                    'kas_id' => $kasAsal->id,
                    'toko_id' => $pb->toko_asal_id,
                    'piutang_tipe_id' => 1,
                    'nominal' => $totalHutang,
                    'sisa' => $totalHutang,
                    'tanggal' => $waktuVerifikasi,
                    'keterangan' => "Piutang barang {$nama} ke {$tokoTujuan->nama}",
                    'status' => '0',
                    'jangka' => 'pendek',
                    'sumber_id' => $pb->id,
                    'sumber_type' => PengirimanBarang::class,
                    'created_by' => $pb->send_by,
                ]);

                KasService::neutralIN(
                    toko_id: $pb->toko_tujuan_id,
                    jenis_barang_id: $jenisBarangId,
                    tipe_kas: $tipeKasTujuan,
                    total_nominal: $totalHutang,
                    item: 'hutang',
                    kategori: 'Hutang',
                    keterangan: "Hutang ke {$tokoAsal->nama}",
                    sumber: $hutangModel,
                    tanggal: $waktuVerifikasi,
                    laba: false
                );

                KasService::neutralIN(
                    toko_id: $pb->toko_asal_id,
                    jenis_barang_id: $jenisBarangId,
                    tipe_kas: $tipeKasAsal,
                    total_nominal: $totalHutang,
                    item: 'piutang',
                    kategori: 'Piutang',
                    keterangan: "Piutang dari {$tokoTujuan->nama}",
                    sumber: $piutangModel,
                    tanggal: $waktuVerifikasi,
                    laba: false
                );
            }

            $pb->update([
                'status' => 'success',
                'verified_by' => $request->verified_by,
                'verified_at' => $waktuVerifikasi,
            ]);

            DB::commit();

            return $this->success(null, 201, 'Verifikasi Pengiriman Barang Berhasil');
        } catch (\Exception $e) {
            DB::rollBack();

            return $this->error(500, $e->getMessage());
        }
    }

    private function recalcHPPGlobal(StockBarang $stock)
    {
        $allStocks = StockBarang::where('barang_id', $stock->barang_id)->get();

        $allStockIds = $allStocks->pluck('id');
        $allBatches = StockBarangBatch::whereIn('stock_barang_id', $allStockIds)->get();

        $totalQty = $allBatches->sum('qty_sisa');
        if ($totalQty <= 0) {
            return;
        }

        $totalValue = 0;
        foreach ($allBatches as $b) {
            $totalValue += ($b->qty_sisa * $b->harga_beli);
        }

        $hppGlobal = round($totalValue / $totalQty, 2);

        foreach ($allStocks as $s) {
            $s->hpp_awal = $s->hpp_baru;
            $s->hpp_baru = $hppGlobal;
            $s->save();
        }
    }
}
