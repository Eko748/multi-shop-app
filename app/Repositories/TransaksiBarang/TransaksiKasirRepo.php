<?php

namespace App\Repositories\TransaksiBarang;

use App\Helpers\RupiahGenerate;
use App\Helpers\TextGenerate;
use App\Models\TransaksiKasir;
use App\Models\TransaksiKasirDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TransaksiKasirRepo
{
    protected $model;

    public function __construct(TransaksiKasir $model)
    {
        $this->model = $model;
    }

    private function applyFilter($query, $filter, bool $includeTrashed = false)
    {
        // Filter Soft Delete (hanya jika tidak menyertakan transaksi yang dihapus)
        if (! $includeTrashed && in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($this->model))) {
            $query->whereNull('deleted_at');
        }

        // 1. Filter Tanggal
        if (! empty($filter->start_date) && ! empty($filter->end_date)) {
            $query->whereBetween('tanggal', [
                Carbon::parse($filter->start_date)->startOfDay(),
                Carbon::parse($filter->end_date)->endOfDay(),
            ]);
        } else {
            $query->whereDate('tanggal', Carbon::today());
        }

        // 2. Filter Search (Nota, Member Name, & Nama Barang)
        if (! empty($filter->search)) {
            $search = trim($filter->search);

            $query->where(function ($q) use ($search, $includeTrashed) {
                // Search Nota
                $q->where('nota', 'like', '%'.$search.'%')
                    // Search Nama Member
                    ->orWhereHas('member', function ($qMember) use ($search) {
                        $qMember->where('nama', 'like', '%'.$search.'%');
                    })
                    // Search Nama Pembuat / Kasir
                    ->orWhereHas('createdBy', function ($qUser) use ($search) {
                        $qUser->where('nama', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('karyawan', function ($qKaryawan) use ($search) {
                        $qKaryawan->where('nama', 'like', '%'.$search.'%');
                    })
                    // Search Nama Barang lewat Relasi Berantai
                    ->orWhereHas('details', function ($qDetail) use ($search, $includeTrashed) {
                        if ($includeTrashed) {
                            $qDetail->withTrashed();
                        } else {
                            $qDetail->whereNull('deleted_at');
                        }
                        $qDetail->whereHas('stockBarangBatch.stockBarang.barang', function ($qBarang) use ($search) {
                            $qBarang->where('nama', 'like', '%'.$search.'%');
                        });
                    });
            });
        }

        // Filter Toko
        if (! empty($filter->toko_id) && strtoupper((string) $filter->toko_id) !== 'ALL') {
            $query->where('toko_id', $filter->toko_id);
        }

        // Filter Nota
        if (! empty($filter->nota)) {
            $query->where('nota', $filter->nota);
        }

        // Filter Pembuat / Kasir (Karyawan baru & created_by lama)
        if (! empty($filter->created_by)) {
            $kasirFilter = (string) $filter->created_by;

            if (str_starts_with($kasirFilter, 'kasir:')) {
                $kasirNama = substr($kasirFilter, 6);
                $query->where(function ($q) use ($kasirNama) {
                    $q->whereHas('karyawan', function ($qk) use ($kasirNama) {
                        $qk->where('nama', $kasirNama);
                    })->orWhere(function ($q2) use ($kasirNama) {
                        $q2->whereNull('karyawan_id')
                            ->whereHas('createdBy', function ($qu) use ($kasirNama) {
                                $qu->where('nama', $kasirNama);
                            });
                    });
                });
            } else {
                $query->where(function ($q) use ($kasirFilter) {
                    $q->where('karyawan_id', $kasirFilter)
                        ->orWhere(function ($q2) use ($kasirFilter) {
                            $q2->whereNull('karyawan_id')
                                ->where('created_by', $kasirFilter);
                        });
                });
            }
        }

        return $query;
    }

    public function sumNominal($filter)
    {
        $query = $this->model->query();
        $this->applyFilter($query, $filter);

        $transactionIds = (clone $query)->pluck('id');

        $totalQty = DB::table('transaksi_kasir_detail')
            ->whereIn('transaksi_kasir_id', $transactionIds)
            ->whereNull('deleted_at')
            ->sum('qty');

        return [
            'qty' => (int) $totalQty,
            'nominal' => RupiahGenerate::build($query->sum('total_nominal')),
        ];
    }

    public function getAll($filter)
    {
        $query = $this->model->withTrashed();
        $this->applyFilter($query, $filter, true);

        if ($filter->role_id == 1) {
            $query->with('toko');
        }

        // Eager load detail (termasuk yang soft-deleted untuk menampilkan qty record transaksi terhapus)
        $query->with([
            'details' => function ($q) {
                $q->withTrashed();
            },
            'details.stockBarangBatch.stockBarang.barang',
            'member',
            'createdBy',
            'karyawan',
        ]);

        // Clone query terfilter untuk kalkulasi total keseluruhan (transaksi terhapus TIDAK masuk Qty/Nominal/Trx)
        $baseQueryForSum = (clone $query)->setEagerLoads([]);
        $activeQuery = (clone $baseQueryForSum)->whereNull('deleted_at');
        $activeIds = (clone $activeQuery)->pluck('id');
        $activeCount = (clone $activeQuery)->count();
        $cancelCount = (clone $baseQueryForSum)->whereNotNull('deleted_at')->count();

        $totalQty = $activeIds->isNotEmpty()
            ? DB::table('transaksi_kasir_detail')
                ->whereIn('transaksi_kasir_id', $activeIds)
                ->whereNull('deleted_at')
                ->sum('qty')
            : 0;

        $totalNominal = (clone $activeQuery)->sum('total_nominal');

        // Pagination / Fetch Data
        $orderDir = strtolower((string) ($filter->order_dir ?? 'asc')) === 'desc' ? 'desc' : 'asc';
        $orderedQuery = $query->orderBy('tanggal', $orderDir)->orderBy('id', $orderDir);

        $transactions = ! empty($filter->limit)
            ? $orderedQuery->paginate($filter->limit)
            : $orderedQuery->get();

        return [
            'transactions' => $transactions,
            'total' => [
                'trx' => (int) $activeCount,
                'cancel' => (int) $cancelCount,
                'qty' => (int) $totalQty,
                'nominal' => RupiahGenerate::build($totalNominal),
            ],
        ];
    }

    public function getNota($limit = 10, $search = null)
    {
        $query = $this->model::select('id', 'nota', 'created_at')
            ->orderByDesc('created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nota', 'like', '%'.$search.'%');
            });
        }

        return $query->paginate($limit);
    }

    public function create(array $data)
    {
        return $this->model::create($data);
    }

    public function detailByPublicId(string $publicId): array
    {
        $kasir = $this->model
            ->with(['createdBy:id,nama', 'karyawan:id,nama', 'member:id,nama,alamat', 'toko:id,nama,alamat'])
            ->where('public_id', $publicId)
            ->firstOrFail();

        $detailKasir = TransaksiKasirDetail::with([
            'stockBarangBatch.stockBarang.barang:id,nama',
        ])
            ->where('transaksi_kasir_id', $kasir->id)
            ->get();

        /** grouping untuk struk */
        $groupedDetails = $detailKasir
            ->groupBy(fn ($item) => $item->stockBarangBatch->stockBarang->barang_id)
            ->map(function ($items) {
                $first = $items->first();

                $barangModel = $first->stockBarangBatch->stockBarang->barang ?? null;

                return [
                    'barang_id' => $barangModel->id ?? null,
                    'nama_barang' => TextGenerate::smartTail($barangModel->nama ?? '-') ?? '-',
                    'qty' => $items->sum('qty'),
                    'harga' => RupiahGenerate::build($first->nominal),
                    'diskon' => RupiahGenerate::build($items->sum('diskon') ?? 0),
                    'total_harga' => RupiahGenerate::build($items->sum('subtotal')),
                ];
            })
            ->values();

        return [
            'kasir' => [
                'id' => $kasir->id,
                'public_id' => $kasir->public_id,
                'nota' => $kasir->nota,
                'tanggal' => $kasir->tanggal->format('d-m-Y H:i:s'),
                'total_qty' => $detailKasir->whereNull('deleted_at')->sum('qty'),
                'total_nominal' => RupiahGenerate::build($kasir->total_nominal ?? 0),
                'total_bayar' => RupiahGenerate::build($kasir->total_bayar ?? 0),
                'total_diskon' => RupiahGenerate::build($kasir->total_diskon ?? 0),
                'total_kembalian' => RupiahGenerate::build(max(0, $kasir->total_bayar - $kasir->total_nominal)),
                'total' => RupiahGenerate::build(($kasir->total_nominal - $kasir->total_diskon) ?? 0),

                'users' => $kasir->createdBy ?? null,
                'karyawan' => $kasir->karyawan ?? null,
                'kasir_nama' => $kasir->karyawan->nama ?? ($kasir->createdBy->nama ?? '-'),
                'member' => $kasir->member ? $kasir->member->nama : 'Guest',
                'alamat_member' => $kasir->member ? $kasir->member->alamat : null,
                'toko' => $kasir->toko ?? null,
                'kasbon' => $kasir->kasbon ?? null,
            ],

            'detail_kasir' => $detailKasir->map(function ($item) {
                $barang = TextGenerate::smartTail($item->stockBarangBatch->stockBarang->barang->nama) ?? '-';
                $qrcode = $item->qrcode ?? null;
                $retur = ($item->retur_qty ?? 0) > 0 ? "— Qty Retur: {$item->retur_qty}" : '';

                return [
                    'id' => $item->id,
                    'qty' => $item->qty,
                    'harga' => RupiahGenerate::build($item->nominal),
                    'subtotal' => RupiahGenerate::build($item->subtotal),
                    'qrcode' => $qrcode,
                    'barang' => [
                        'nama_barang' => $barang,
                    ],
                    'text' => "
                        <div style='display: flex; align-items: center; gap: 8px;' class='p-1'>
                            <div style='display: flex; flex-direction: column; line-height: 1.2;'>
                                <span style='font-weight: 550; font-size: 12px;'>{$barang}</span>
                                <small class='text-dark'>
                                    <span id='copy-qrcode-{$item->id}' class='font-weight-bold'>{$qrcode}</span> {$retur}
                                </small>
                            </div>
                        </div>
                    ",
                ];
            }),

            'grouped_details' => $groupedDetails,
        ];
    }

    public function print(string $publicId): array
    {
        $kasir = $this->model
            ->with([
                'createdBy:id,nama',
                'karyawan:id,nama',
                'member:id,nama,alamat',
                'toko:id,nama,alamat',
            ])
            ->where('public_id', $publicId)
            ->firstOrFail();

        $detailKasir = TransaksiKasirDetail::with([
            'stockBarangBatch.stockBarang.barang:id,nama',
        ])
            ->where('transaksi_kasir_id', $kasir->id)
            ->get();

        /** =========================
         * GROUPING DETAIL STRUK
         * ========================= */
        $groupedDetails = $detailKasir
            ->groupBy(fn ($item) => $item->stockBarangBatch->stockBarang->barang_id)
            ->map(function ($items) {
                $first = $items->first();

                $barang = $first->stockBarangBatch->stockBarang->barang ?? null;

                $totalQty = $items->sum('qty');
                $totalHarga = $items->sum('subtotal');
                $totalDiskon = $items->sum('diskon');

                return [
                    'barang_id' => $barang->id ?? null,
                    'nama_barang' => TextGenerate::smartTail($barang->nama ?? '-'),

                    'qty' => $totalQty,

                    // 🔥 lebih akurat (kalau beda batch beda harga)
                    'harga' => RupiahGenerate::build(
                        $totalQty > 0 ? $totalHarga / $totalQty : 0
                    ),

                    'diskon' => RupiahGenerate::build($totalDiskon ?? 0),

                    'total_harga' => RupiahGenerate::build($totalHarga),
                ];
            })
            ->values();

        /** =========================
         * RESPONSE PRINT STRUK
         * ========================= */
        return [
            'toko' => [
                'nama' => $kasir->toko->nama ?? '-',
                'alamat' => $kasir->toko->alamat ?? '-',
            ],

            'nota' => [
                'no_nota' => $kasir->nota,
                'tanggal' => $kasir->tanggal->format('d-m-Y H:i:s'),
                'member' => $kasir->member
                    ? $kasir->member->nama
                    : 'Guest',
                'alamat_member' => $kasir->member
                    ? $kasir->member->alamat
                    : null,
                'kasir' => $kasir->karyawan->nama ?? ($kasir->createdBy->nama ?? '-'),
            ],

            'detail' => $groupedDetails,

            'total' => [
                'total_harga' => RupiahGenerate::build($kasir->total_nominal ?? 0),
                'total_potongan' => RupiahGenerate::build($kasir->total_diskon ?? 0),
                'total_bayar' => RupiahGenerate::build(
                    ($kasir->total_nominal - $kasir->total_diskon) ?? 0
                ),
                'dibayar' => RupiahGenerate::build($kasir->total_bayar ?? 0),
                'kembalian' => RupiahGenerate::build(
                    max(0, ($kasir->total_bayar ?? 0) - ($kasir->total_nominal ?? 0))
                ),
                'sisa_pembayaran' => RupiahGenerate::build(0),
            ],

            'footer' => 'Terima Kasih',
        ];
    }

    public function update($id, array $data)
    {
        $item = $this->model::find($id);
        if ($item) {
            $item->update($data);
        }

        return $item;
    }

    public function delete($id, $data)
    {
        $item = $this->model::where('public_id', $id)->first();
        if (! $item) {
            return false;
        }

        $item->update(['deleted_by' => $data['deleted_by']]);

        return $item->delete();
    }

    public function count()
    {
        return $this->model::count();
    }
}
