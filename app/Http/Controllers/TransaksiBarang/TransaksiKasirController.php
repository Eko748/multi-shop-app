<?php

namespace App\Http\Controllers\TransaksiBarang;

use App\Helpers\PinCheck;
use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\DetailKasir;
use App\Models\DetailPembelianBarang;
use App\Models\DetailStockBarang;
use App\Models\DetailToko;
use App\Models\Karyawan;
use App\Models\Kasbon;
use App\Models\Kasir;
use App\Models\LevelHarga;
use App\Models\Member;
use App\Models\Promo;
use App\Models\StockBarang;
use App\Models\Toko;
use App\Models\User;
use App\Services\TransaksiBarang\TransaksiKasirCancelService;
use App\Services\TransaksiBarang\TransaksiKasirService;
use App\Traits\ApiResponse;
use App\Traits\HasFilter;
use Carbon\Carbon;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Label\Font\NotoSans;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class TransaksiKasirController extends Controller
{
    use ApiResponse, HasFilter;

    private array $menu = [];

    protected $service;

    protected TransaksiKasirCancelService $cancelService;

    public function __construct(
        TransaksiKasirService $service,
        ?TransaksiKasirCancelService $cancelService = null
    ) {
        $this->menu;
        $this->title = [
            'Transaksi Kasir',
        ];
        $this->service = $service;
        $this->cancelService = $cancelService ?? app(TransaksiKasirCancelService::class);
    }

    public function index(Request $request)
    {
        $menu = [$this->title[0], $this->label[1]];
        $user = Auth::user();
        $activeTokoRaw = (string) session('active_toko_id', $user->toko_id ?? '');
        $tokoId = strtoupper($activeTokoRaw) === 'ALL' || $activeTokoRaw === ''
            ? (int) ($user->getRawOriginal('toko_id') ?? 0)
            : (int) $activeTokoRaw;
        $defaultKaryawan = $this->resolveDefaultKaryawan($tokoId, $user);

        return view('transaksi.kasir.index', compact('menu', 'defaultKaryawan'));
    }

    public function indexV2(Request $request)
    {
        $menu = ['Transaksi Kasir v2', $this->label[1]];
        $user = Auth::user();
        $tokos = $user->role_id == 1
            ? Toko::select('id', 'singkatan', 'nama')->orderBy('id')->get()
            : collect();

        $activeTokoRaw = (string) session('active_toko_id', $user->toko_id ?? '');
        $tokoId = strtoupper($activeTokoRaw) === 'ALL' || $activeTokoRaw === '' ? 0 : (int) $activeTokoRaw;
        $defaultKaryawan = $this->resolveDefaultKaryawan($tokoId, $user);

        return view('transaksi.kasir.v2', compact('menu', 'tokos', 'defaultKaryawan'));
    }

    private function resolveDefaultKaryawan(int $tokoId, $user): ?Karyawan
    {
        if ($tokoId <= 0) {
            return null;
        }

        $roleName = strtolower(trim((string) ($user->role->name ?? $user->leveluser->name ?? '')));
        $isKasir = $roleName === 'kasir';

        if ($isKasir && ! empty($user->nama)) {
            $matched = Karyawan::where('toko_id', $tokoId)
                ->whereRaw('LOWER(nama) = ?', [mb_strtolower(trim($user->nama))])
                ->first();

            if ($matched) {
                return $matched;
            }
        }

        return Karyawan::where('toko_id', $tokoId)
            ->orderBy('id', 'asc')
            ->first();
    }

    public function indexCancel(Request $request)
    {
        $menu = ['Riwayat Cancel Nota', $this->label[1]];

        return view('transaksi.kasir.cancel', compact('menu'));
    }

    public function get(Request $request)
    {
        try {
            $tokoId = $request->filled('filter_toko_id')
                ? $request->input('filter_toko_id')
                : $request->input('toko_id');

            if (strtoupper((string) $tokoId) === 'ALL') {
                $tokoId = null;
            }

            $ascending = $request->has('ascending') ? (int) $request->input('ascending') : 1;
            $orderDir = $ascending === 1 ? 'asc' : 'desc';

            $filter = $this->makeFilter(
                $request,
                10,
                [
                    'role_id' => $request->input('role_id'),
                    'toko_id' => $tokoId,
                    'nota' => $request->input('nota'),
                    'created_by' => $request->input('created_by'),
                    'order_dir' => $orderDir,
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

    public function getCancel(Request $request)
    {
        try {
            $filter = $this->makeFilter(
                $request,
                30,
                [
                    'role_id' => $request->input('role_id'),
                    'toko_id' => $request->input('toko_id'),
                    'nota' => $request->input('nota'),
                    'status_cancel' => $request->input('status_cancel'),
                ]
            );
            $data = $this->cancelService->getAll($filter);

            return $this->success($data['data'], 200, 'Berhasil', $data['pagination']);
        } catch (Exception $e) {
            return $this->error(500, "Gagal mengambil data cancel {$this->title[0]}", [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function getUsers(Request $request)
    {
        try {
            $limit = max(1, (int) $request->input('limit', 30));
            $page = max(1, (int) $request->input('page', 1));
            $search = trim((string) $request->input('search', ''));
            $tokoId = $request->filled('filter_toko_id')
                ? $request->input('filter_toko_id')
                : $request->input('toko_id');

            if (strtoupper((string) $tokoId) === 'ALL') {
                $tokoId = null;
            }

            // 1. Nama Karyawan (kasir baru, per toko jika difilter)
            $karyawanQuery = Karyawan::query()->select('nama');
            if (! empty($tokoId)) {
                $karyawanQuery->where('toko_id', $tokoId);
            }
            if ($search !== '') {
                $karyawanQuery->where('nama', 'like', '%'.$search.'%');
            }
            $karyawanNames = $karyawanQuery->pluck('nama');

            // 2. Nama User pembuat transaksi lama (karyawan_id masih null)
            $userQuery = User::query()
                ->select('nama')
                ->whereIn('id', function ($sub) use ($tokoId) {
                    $sub->select('created_by')
                        ->from('transaksi_kasir')
                        ->whereNull('deleted_at')
                        ->whereNull('karyawan_id');

                    if (! empty($tokoId)) {
                        $sub->where('toko_id', $tokoId);
                    }
                });
            if ($search !== '') {
                $userQuery->where('nama', 'like', '%'.$search.'%');
            }
            $userNames = $userQuery->pluck('nama');

            // Gabungkan & hilangkan duplikat jika nama User dan Karyawan sama persis
            $allNames = $karyawanNames
                ->merge($userNames)
                ->map(fn ($nama) => trim((string) $nama))
                ->filter(fn ($nama) => $nama !== '')
                ->unique()
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values();

            $total = $allNames->count();
            $offset = ($page - 1) * $limit;
            $pagedNames = $allNames->slice($offset, $limit)->values();

            $data = $pagedNames->map(function ($nama) {
                return [
                    'id' => 'kasir:'.$nama,
                    'text' => $nama,
                ];
            });

            return response()->json([
                'data' => $data,
                'pagination' => [
                    'more' => ($offset + $pagedNames->count()) < $total,
                ],
            ]);
        } catch (Exception $e) {
            return $this->error(500, 'Gagal mengambil data pembuat transaksi', [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function post(Request $request)
    {
        try {
            $validated = $request->validate([
                'toko_id' => 'required|exists:toko,id',
                'created_by' => 'required|exists:users,id',
                'karyawan_id' => 'required|exists:karyawan,id',
                'member_id' => 'nullable',
                'metode' => 'required|in:cash,cashless',
                // 'tanggal' dihapus: tidak boleh dikirim dari client
                'total_qty' => 'required|integer|min:1',
                'total_nominal' => 'required|numeric|min:0',
                'total_bayar' => 'required|numeric|min:0',
                'details' => 'required|array|min:1',
                'details.*.barang_id' => 'required|exists:barang,id',
                'details.*.qty' => 'required|integer|min:1',
                'details.*.nominal' => 'required|numeric|min:0',
            ]);

            $karyawanValid = Karyawan::where('id', $validated['karyawan_id'])
                ->where('toko_id', $validated['toko_id'])
                ->exists();

            if (! $karyawanValid) {
                return $this->error(422, 'Karyawan tidak terdaftar pada toko yang dipilih.', [
                    'karyawan_id' => ['Karyawan tidak terdaftar pada toko yang dipilih.'],
                ]);
            }

            // Waktu transaksi mutlak dari server
            $validated['tanggal'] = now()->format('Y-m-d H:i:s');

            $data = $this->service->create($validated);

            return $this->success($data, 201, "{$this->title[0]} berhasil disimpan.");
        } catch (ValidationException $e) {
            return $this->error(422, 'Validation Error', $e->errors());
        } catch (\Exception $e) {
            return $this->error(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function detail(Request $request)
    {
        try {
            $data = $this->service->detail($request->id);

            return $this->success(
                $data,
                200,
                "{$this->title[0]} berhasil diambil."
            );
        } catch (ValidationException $e) {
            return $this->error(422, 'Validation Error', $e->errors());
        } catch (\Exception $e) {
            return $this->error(500, 'Terjadi kesalahan saat mengambil detail kasir.', [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function print(Request $request)
    {
        try {
            $data = $this->service->print($request->id);

            return $this->success(
                $data,
                200,
                "{$this->title[0]} berhasil diambil."
            );
        } catch (ValidationException $e) {
            return $this->error(422, 'Validation Error', $e->errors());
        } catch (\Exception $e) {
            return $this->error(500, 'Terjadi kesalahan saat mengambil detail kasir.', [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $validated = $request->validate([
                'public_id' => 'required|string|exists:transaksi_kasir,public_id',
                'deleted_by' => 'required|integer|exists:users,id',
                'pin' => 'required|integer',
                'toko_id' => 'required|integer|exists:toko,id',
                'message' => 'required|string',
            ]);

            $pinCheck = PinCheck::validate($validated['toko_id'], $validated['pin']);

            if (! $pinCheck['status']) {
                return $this->error(403, $pinCheck['message']);
            }

            $deleted = $this->service->delete($validated['public_id'], $validated);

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

    public function deleteDetail(Request $request)
    {
        try {
            $validated = $request->validate([
                // Validasi diarahkan ke ID / public_id milik DETAIL transaksi
                'transaksi_kasir_detail_id' => 'required|integer|exists:transaksi_kasir_detail,id',
                'deleted_by' => 'required|integer|exists:users,id',
                'toko_id' => 'required|integer|exists:toko,id',
                'message' => 'nullable|string',
            ]);

            // $pinCheck = PinCheck::validate($validated['toko_id'], $validated['pin']);

            // if (! $pinCheck['status']) {
            //     return $this->error(403, $pinCheck['message']);
            // }

            // Panggil service delete per detail
            $result = $this->service->deleteDetail($validated['transaksi_kasir_detail_id'], $validated);

            if (! $result) {
                return $this->error(404, 'Detail data tidak ditemukan atau sudah dihapus');
            }

            return $this->success(null, 200, $result['message']);
        } catch (ValidationException $e) {
            return $this->error(422, 'Validation Error', $e->errors());
        } catch (Exception $e) {
            return $this->error(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function getHarga(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|string', // QR Code/id_barang dari frontend
            'id_member' => 'required|string',
            'id_toko' => 'required|integer',
        ]);

        $idBarangParam = $request->input('id_barang'); // Format: qr1,qr2,qr3/123
        $memberId = $request->input('id_member');
        $idToko = $request->input('id_toko');

        // Pastikan format benar
        if (! str_contains($idBarangParam, '/')) {
            return response()->json(['error' => 'Format id_barang tidak valid. Gunakan format qrcode1,qrcode2/.../id_barang.'], 400);
        }

        [$qrCodeString, $idBarang] = explode('/', $idBarangParam, 2);
        $qrCodes = array_filter(explode(',', $qrCodeString)); // pisahkan jadi array

        try {
            // Ambil semua detail pembelian berdasarkan qrcode[] dan id_barang
            $barangDetails = DetailPembelianBarang::whereIn('qrcode', $qrCodes)
                ->where('id_barang', $idBarang)
                ->get();

            if ($barangDetails->isEmpty()) {
                return response()->json(['error' => 'Barang tidak ditemukan berdasarkan QR Code.'], 404);
            }

            $barang = Barang::find($idBarang);
            if (! $barang) {
                return response()->json(['error' => 'Barang tidak ditemukan.'], 404);
            }

            $stock = 0;
            if ((int) $idToko === 1) {
                $stock = DetailStockBarang::whereIn('id_detail_pembelian', function ($query) use ($qrCodes) {
                    $query->select('id')
                        ->from('detail_pembelian_barang')
                        ->whereIn('qrcode', $qrCodes);
                })
                    ->where('id_barang', $idBarang)
                    ->where('qty_now', '>', 0)
                    ->sum('qty_now');
            } else {
                $stock = DetailToko::whereIn('qrcode', $qrCodes)
                    ->where('id_toko', $idToko)
                    ->sum('qty');
            }

            // Parsing level harga
            $levelHarga = is_string($barang->level_harga) ? json_decode($barang->level_harga, true) : $barang->level_harga;

            // Jika Guest
            if ($memberId === 'Guest') {
                $filteredHarga = collect($levelHarga)
                    ->sortByDesc(fn ($harga) => (int) explode(' : ', $harga)[1])
                    ->values()
                    ->map(fn ($harga) => intval(explode(' : ', $harga)[1]));

                return response()->json([
                    'filteredHarga' => $filteredHarga,
                    'id_barang' => $barang->id,
                    'nama_barang' => $barang->nama_barang,
                    'stock' => $stock,
                ]);
            }

            // Member validasi
            $member = Member::find($memberId);
            if (! $member) {
                return response()->json(['error' => 'Member tidak ditemukan.'], 404);
            }

            $levelInfo = is_string($member->level_info) ? json_decode($member->level_info, true) : $member->level_info;
            $jenisBarangId = $barang->id_jenis_barang;

            // Ambil level id yang cocok
            $levelIds = collect($levelInfo)->map(function ($info) use ($jenisBarangId) {
                [$infoJenisBarangId, $infoLevelId] = explode(' : ', $info);

                return intval($infoJenisBarangId) === intval($jenisBarangId) ? intval($infoLevelId) : null;
            })->filter();

            $levelNames = LevelHarga::whereIn('id', $levelIds)->pluck('nama_level_harga');

            // Filter harga
            $filteredHarga = collect($levelHarga)->filter(function ($harga) use ($levelNames) {
                return $levelNames->contains(fn ($levelName) => str_contains($harga, $levelName));
            })->map(fn ($harga) => intval(explode(' : ', $harga)[1]))->values();

            $response = count($filteredHarga) === 1 ? $filteredHarga->first() : $filteredHarga;

            return response()->json([
                'filteredHarga' => $response,
                'id_barang' => $barang->id,
                'nama_barang' => $barang->nama_barang,
                'stock' => $stock,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan pada server: '.$e->getMessage(),
                'status_code' => 500,
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $idBarangs = array_values(array_filter($request->input('id_barang', []), fn ($v) => ! empty($v)));
            $qtys = array_values(array_filter($request->input('qty', []), fn ($v) => ! empty($v)));
            $hargaBarangs = array_values(array_filter($request->input('harga', []), fn ($v) => ! empty($v)));

            $maxCount = max(count($idBarangs), count($qtys), count($hargaBarangs));
            $idBarangs = $this->fillArrayToMatchCount($idBarangs, $maxCount);
            $qtys = $this->fillArrayToMatchCount($qtys, $maxCount);
            $hargaBarangs = $this->fillArrayToMatchCount($hargaBarangs, $maxCount);

            if (count($idBarangs) !== count($qtys) || count($idBarangs) !== count($hargaBarangs)) {
                return redirect()->back()->with('error', 'Data tidak sinkron.');
            }

            $user = Auth::user();
            $tglTransaksi = Carbon::now();

            $kasir = Kasir::create([
                'id_member' => $request->id_member == 'Guest' ? 0 : $request->id_member,
                'id_users' => $user->id,
                'tgl_transaksi' => $tglTransaksi,
                'id_toko' => $user->id_toko,
                'nama_guest' => $request->nama_guest ?? null,
                'total_item' => 0,
                'total_nilai' => 0,
                'no_nota' => $request->no_nota,
                'metode' => $request->metode,
                'jml_bayar' => (float) str_replace(',', '', $request->jml_bayar),
                'kembalian' => (float) $request->kembalian,
            ]);

            $totalItem = 0;
            $totalNilai = 0;
            $totalDiskon = 0;
            $counter = 1;
            $detailInserted = 0;

            foreach ($idBarangs as $index => $id_barang) {
                $qty = (float) $qtys[$index];
                $harga_barang = (float) $hargaBarangs[$index];
                if (! $qty || ! $harga_barang) {
                    continue;
                }

                $parts = explode('/', $id_barang);
                $barcodeStr = $parts[0];
                $id_barang_final = end($parts);
                $qrParts = explode(',', $barcodeStr);

                $sisaQty = $qty;
                $subCounter = 1;

                // Promo dan potongan harga
                $promo = Promo::where('id_barang', $id_barang_final)
                    ->where('status', 'ongoing')
                    ->where('dari', '<=', $tglTransaksi)
                    ->where('sampai', '>=', $tglTransaksi)
                    ->where('id_toko', $user->id_toko)
                    ->first();

                $potongan = 0;
                if ($promo && $qty >= $promo->minimal) {
                    $diskon = $promo->diskon;
                    $qtyDiskon = $promo->jumlah ? min($qty, $promo->jumlah - $promo->terjual) : $qty;
                    $potongan = ($harga_barang * $diskon / 100) * $qtyDiskon;
                    $totalDiskon += $potongan;

                    if ($promo->jumlah) {
                        $promo->terjual += $qtyDiskon;
                        if ($promo->terjual >= $promo->jumlah) {
                            $promo->status = 'done';
                        }
                    } else {
                        $promo->terjual += $qty;
                    }

                    $promo->save();
                }

                if ((int) $user->id_toko === 1) {
                    // Pusat: Ambil dari detail_stock
                    $stocks = DB::table('detail_stock as ds')
                        ->join('detail_pembelian_barang as dpb', 'ds.id_detail_pembelian', '=', 'dpb.id')
                        ->where('dpb.id_barang', $id_barang_final)
                        ->whereIn('dpb.qrcode', $qrParts)
                        ->where('ds.qty_now', '>', 0)
                        ->orderByDesc('ds.qty_now')
                        ->select('ds.id', 'ds.qty_now', 'dpb.id as id_detail_pembelian', 'dpb.qrcode', 'dpb.id_supplier')
                        ->get();

                    foreach ($stocks as $stock) {
                        if ($sisaQty <= 0) {
                            break;
                        }

                        $ambilQty = min($sisaQty, $stock->qty_now);
                        $sisaQty -= $ambilQty;

                        $tglFormat = $tglTransaksi->format('dmY');
                        $qrValue = "{$tglFormat}TK{$user->id_toko}MM{$kasir->id_member}ID{$kasir->id}-{$counter}-{$subCounter}";
                        $qrPath = "qrcodes/trx_kasir/{$kasir->id}-{$counter}-{$subCounter}.png";
                        $qrFullPath = storage_path('app/public/'.$qrPath);

                        if (! file_exists(dirname($qrFullPath))) {
                            mkdir(dirname($qrFullPath), 0755, true);
                        }

                        $qr = QrCode::create($qrValue)->setEncoding(new Encoding('UTF-8'))->setSize(200)->setMargin(10);
                        $writer = new PngWriter;
                        $writer->write($qr, null, Label::create($qrValue)->setFont(new NotoSans(12)))->saveToFile($qrFullPath);

                        $stockInfo = StockBarang::where('id_barang', $id_barang_final)->first();
                        $hpp_jual = $stockInfo ? $stockInfo->hpp_baru : 0;

                        DetailKasir::create([
                            'id_kasir' => $kasir->id,
                            'id_barang' => $id_barang_final,
                            'id_supplier' => $stock->id_supplier,
                            'id_detail_pembelian' => $stock->id_detail_pembelian,
                            'qty' => $ambilQty,
                            'harga' => $harga_barang,
                            'diskon' => $potongan,
                            'total_harga' => $ambilQty * $harga_barang,
                            'qrcode' => $qrValue,
                            'qrcode_path' => $qrPath,
                            'hpp_jual' => $hpp_jual,
                            'qrcode_pembelian' => $stock->qrcode,
                        ]);

                        // Kurangi stok pusat
                        $detailStock = DetailStockBarang::find($stock->id);
                        if ($detailStock) {
                            $detailStock->qty_now = max(0, $detailStock->qty_now - $ambilQty);
                            $detailStock->qty_out += $ambilQty;
                            $detailStock->save();
                        }
                        StockBarang::where('id_barang', $id_barang_final)->decrement('stock', $ambilQty);

                        $totalItem += $ambilQty;
                        $totalNilai += $ambilQty * $harga_barang;
                        $subCounter++;
                    }

                    if ($sisaQty > 0) {
                        return redirect()->back()->with('error', "Stok pusat tidak mencukupi untuk barang ID: $id_barang_final.");
                    }
                } else {
                    // Cabang
                    $detailTokos = DetailToko::where('id_toko', $user->id_toko)
                        ->whereIn('qrcode', $qrParts)
                        ->where('qty', '>', 0)
                        ->orderByDesc('qty')
                        ->get();

                    foreach ($detailTokos as $detailToko) {
                        if ($sisaQty <= 0) {
                            break;
                        }

                        $ambilQty = min($sisaQty, $detailToko->qty);
                        $sisaQty -= $ambilQty;

                        $tglFormat = $tglTransaksi->format('dmY');
                        $qrValue = "{$tglFormat}TK{$user->id_toko}MM{$kasir->id_member}ID{$kasir->id}-{$counter}-{$subCounter}";
                        $qrPath = "qrcodes/trx_kasir/{$kasir->id}-{$counter}-{$subCounter}.png";
                        $qrFullPath = storage_path('app/public/'.$qrPath);

                        if (! file_exists(dirname($qrFullPath))) {
                            mkdir(dirname($qrFullPath), 0755, true);
                        }

                        $qr = QrCode::create($qrValue)->setEncoding(new Encoding('UTF-8'))->setSize(200)->setMargin(10);
                        $writer = new PngWriter;
                        $writer->write($qr, null, Label::create($qrValue)->setFont(new NotoSans(12)))->saveToFile($qrFullPath);

                        $stockInfo = StockBarang::where('id_barang', $id_barang_final)->first();
                        $hpp_jual = $stockInfo ? $stockInfo->hpp_baru : 0;

                        DetailKasir::create([
                            'id_kasir' => $kasir->id,
                            'id_barang' => $id_barang_final,
                            'id_supplier' => $detailToko->id_supplier,
                            'id_detail_pembelian' => null,
                            'qty' => $ambilQty,
                            'harga' => $harga_barang,
                            'diskon' => $potongan,
                            'total_harga' => $ambilQty * $harga_barang,
                            'qrcode' => $qrValue,
                            'qrcode_path' => $qrPath,
                            'hpp_jual' => $hpp_jual,
                            'qrcode_pembelian' => $detailToko->qrcode,
                        ]);

                        $detailToko->decrement('qty', $ambilQty);

                        $totalItem += $ambilQty;
                        $totalNilai += $ambilQty * $harga_barang;
                        $subCounter++;
                    }

                    if ($sisaQty > 0) {
                        return redirect()->back()->with('error', "Stok tidak mencukupi untuk barang ID: $id_barang_final.");
                    }
                }

                $detailInserted++;
                $counter++;
            }

            if ($detailInserted === 0) {
                DB::rollBack();

                return response()->json([
                    'status' => 'error',
                    'message' => 'Minimal harus ada satu barang dalam transaksi.',
                ], 422);
            }

            // ✅ Ambil nilai akhir transaksi
            $totalTransaksi = $totalNilai - $totalDiskon;
            $toko = \App\Models\Toko::find($user->id_toko);

            // Kalau tidak menerima kasbon (false)
            if (! $toko->kasbon && $kasir->jml_bayar < $totalTransaksi) {
                DB::rollBack();

                return response()->json([
                    'status' => 'error',
                    'message' => 'Toko ini tidak menerima kasbon, jumlah bayar minimal harus >= SubTotal Transaksi.',
                ], 422);
            }

            // Hitung kembalian
            $kembalian = $kasir->jml_bayar - $totalTransaksi;
            $kasir->update([
                'total_item' => $totalItem,
                'total_nilai' => $totalNilai,
                'total_diskon' => $totalDiskon,
                'kembalian' => $kembalian > 0 ? $kembalian : 0,
            ]);

            // Kalau toko menerima kasbon (true) dan jml_bayar kurang → buat kasbon
            if ($toko->kasbon && $kasir->jml_bayar < $totalTransaksi) {
                $sisaBayar = $totalTransaksi - $kasir->jml_bayar;

                Kasbon::create([
                    'id_kasir' => $kasir->id,
                    'id_member' => $kasir->id_member,
                    'utang' => $sisaBayar,
                    'utang_sisa' => $sisaBayar,
                    'status' => 'BL',
                ]);
            }

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Data berhasil disimpan', 'data' => $kasir]);
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Gagal simpan transaksi', ['error' => $th->getMessage()]);

            return response()->json(['status' => 'error', 'message' => 'Gagal menyimpan transaksi', 'error' => $th->getMessage()], 500);
        }
    }

    private function fillArrayToMatchCount(array $array, int $count)
    {
        while (count($array) < $count) {

            $array[] = end($array) ?: 0;
        }

        return $array;
    }
}
