<?php

namespace App\Http\Controllers\LaporanKeuangan;

use App\Helpers\RupiahGenerate;
use App\Http\Controllers\Controller;
use App\Models\Toko;
use App\Services\DompetSaldoService;
use App\Services\KasService;
use App\Services\LabaRugiService;
use App\Services\NeracaKeuanganService;
use Illuminate\Http\Request;

class NeracaController extends Controller
{
    private array $menu = [];

    protected $labaRugiService;

    protected $kasService;

    protected $dompetSaldoService;

    protected $neracaKeuanganService;

    public function __construct(LabaRugiService $labaRugiService, KasService $kasService, DompetSaldoService $dompetSaldoService, NeracaKeuanganService $neracaKeuanganService)
    {
        $this->menu;
        $this->title = [
            'Neraca',
        ];

        $this->labaRugiService = $labaRugiService;
        $this->kasService = $kasService;
        $this->dompetSaldoService = $dompetSaldoService;
        $this->neracaKeuanganService = $neracaKeuanganService;
    }

    public function index()
    {
        $menu = [$this->title[0], $this->label[4]];

        return view('laporankeuangan.neraca.index', compact('menu'));
    }

    public function getNeraca(Request $request)
    {
        try {
            $month = $request->input('month', now()->month);
            $year = $request->input('year', now()->year);
            $tokoId = $request->input('toko_id');

            if (empty($tokoId)) {
                $tokos = \App\Models\Toko::all();

                $accumulatedData = null;

                // Inisialisasi struktur note agar sama persis dengan return getStockProblem()
                $accumulatedNote = [
                    'stock_hilang' => ['qty' => 0, 'total_hpp' => 0],
                    'stock_mati' => ['qty' => 0, 'total_hpp' => 0],
                ];

                foreach ($tokos as $toko) {
                    $result = $this->neracaKeuanganService->generateNeraca($month, $year, $toko->id, false);

                    // Akumulasi langsung nilai stock_hilang
                    if (isset($result['note']['stock_hilang'])) {
                        $accumulatedNote['stock_hilang']['qty'] += (int) ($result['note']['stock_hilang']['qty'] ?? 0);
                        $accumulatedNote['stock_hilang']['total_hpp'] += (int) ($result['note']['stock_hilang']['total_hpp'] ?? 0);
                    }

                    // Akumulasi langsung nilai stock_mati
                    if (isset($result['note']['stock_mati'])) {
                        $accumulatedNote['stock_mati']['qty'] += (int) ($result['note']['stock_mati']['qty'] ?? 0);
                        $accumulatedNote['stock_mati']['total_hpp'] += (int) ($result['note']['stock_mati']['total_hpp'] ?? 0);
                    }

                    if ($accumulatedData === null) {
                        $accumulatedData = $result['data'];
                    } else {
                        $accumulatedData = $this->sumNeracaStructure($accumulatedData, $result['data']);
                    }
                }

                $finalData = $accumulatedData ?? [];
                $finalNote = $accumulatedNote;
            } else {
                $data = $this->neracaKeuanganService->generateNeraca($month, $year, $tokoId);
                $finalData = $data['data'];
                $finalNote = $data['note'];
            }

            return response()->json([
                'data' => $finalData,
                'note' => $finalNote,
                'status_code' => 200,
                'errors' => false,
                'message' => 'Berhasil',
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Tidak Ada',
                'message_back' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine(),
                'status_code' => 500,
            ], 500);
        }
    }

    private function sumNeracaStructure(array $base, array $incoming): array
    {
        foreach ($base as $i => $category) {
            $base[$i]['total'] += $incoming[$i]['total'] ?? 0;
            $base[$i]['format'] = RupiahGenerate::build($base[$i]['total']);

            foreach ($category['subkategori'] as $j => $subcat) {
                $base[$i]['subkategori'][$j]['total'] += $incoming[$i]['subkategori'][$j]['total'] ?? 0;
                $base[$i]['subkategori'][$j]['format'] = RupiahGenerate::build($base[$i]['subkategori'][$j]['total']);

                $baseItems = $subcat['item'] ?? [];
                $incomingItems = $incoming[$i]['subkategori'][$j]['item'] ?? [];

                $base[$i]['subkategori'][$j]['item'] = $this->mergeSubcategoryItems($baseItems, $incomingItems);
            }
        }

        return $base;
    }

    private function mergeSubcategoryItems(array $baseItems, array $incomingItems): array
    {
        $result = $baseItems;

        $parentIndexByKode = [];
        $childIndexByKey = [];

        foreach ($result as $idx => $item) {
            if (! empty($item['sub'])) {
                $childKey = $item['sub'] . '|' . $this->normalizeItemName($item['nama'] ?? '');
                $childIndexByKey[$childKey] = $idx;
            } elseif (isset($item['kode'])) {
                $parentIndexByKode[$item['kode']] = $idx;
            }
        }

        $newChildrenBySub = [];

        foreach ($incomingItems as $incItem) {
            if (! empty($incItem['sub'])) {
                $sub = $incItem['sub'];
                $childKey = $sub . '|' . $this->normalizeItemName($incItem['nama'] ?? '');

                if (isset($childIndexByKey[$childKey])) {
                    $idx = $childIndexByKey[$childKey];
                    $result[$idx] = $this->accumulateItem($result[$idx], $incItem);
                } else {
                    $newChildrenBySub[$sub][] = $incItem;
                }
            } elseif (isset($incItem['kode'])) {
                $kode = $incItem['kode'];
                if (isset($parentIndexByKode[$kode])) {
                    $idx = $parentIndexByKode[$kode];
                    $result[$idx] = $this->accumulateItem($result[$idx], $incItem);
                } else {
                    $result[] = $incItem;
                    $parentIndexByKode[$kode] = count($result) - 1;
                }
            }
        }

        if (! empty($newChildrenBySub)) {
            $rebuilt = [];
            foreach ($result as $item) {
                $rebuilt[] = $item;
                $kode = $item['kode'] ?? null;
                if ($kode && empty($item['sub']) && isset($newChildrenBySub[$kode])) {
                    foreach ($newChildrenBySub[$kode] as $newChild) {
                        $rebuilt[] = $newChild;
                    }
                    unset($newChildrenBySub[$kode]);
                }
            }

            foreach ($newChildrenBySub as $remaining) {
                foreach ($remaining as $newChild) {
                    $rebuilt[] = $newChild;
                }
            }

            $result = $rebuilt;
        }

        // Rapikan penomoran kode child per group sub agar berurutan
        $subCounters = [];
        foreach ($result as $idx => $item) {
            if (! empty($item['sub'])) {
                $sub = $item['sub'];
                $subCounters[$sub] = ($subCounters[$sub] ?? 0) + 1;
                $result[$idx]['kode'] = $sub . '.' . $subCounters[$sub];
            }
        }

        return $result;
    }

    private function accumulateItem(array $baseItem, array $incItem): array
    {
        $baseItem['nilai'] = ($baseItem['nilai'] ?? 0) + ($incItem['nilai'] ?? 0);
        $baseItem['format'] = RupiahGenerate::build($baseItem['nilai']);

        $baseName = $baseItem['nama'] ?? '';
        $incName = $incItem['nama'] ?? '';

        preg_match('/\(([\d\.]+)\)$/', $baseName, $baseMatch);
        preg_match('/\(([\d\.]+)\)$/', $incName, $incMatch);

        if (! empty($baseMatch) && ! empty($incMatch)) {
            $baseQty = (int) str_replace('.', '', $baseMatch[1]);
            $incQty = (int) str_replace('.', '', $incMatch[1]);
            $totalQty = $baseQty + $incQty;

            $baseItem['nama'] = preg_replace(
                '/\([\d\.]+\)$/',
                '(' . number_format($totalQty, 0, ',', '.') . ')',
                $baseName
            );
        }

        return $baseItem;
    }

    private function normalizeItemName(string $name): string
    {
        return trim((string) preg_replace('/\s*\([\d\.]+\)$/', '', $name));
    }
}
