<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('orders/index', [
            'orders' => Order::query()->latest()->get(),
            'result' => $request->session()->pull('import_result'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('orders/import');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,text', 'max:10240'],
        ]);

        $result = $this->import($request->file('file'));

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Import selesai: {$result['total']} total, {$result['success']} berhasil, {$result['failed']} gagal.",
        ]);

        return to_route('orders.index')->with('import_result', $result);
    }

    private function import(UploadedFile $file): array
    {
        $existing = Order::query()->pluck('order_number')->flip();

        $handle = fopen($file->getRealPath(), 'r');

        if ($handle === false) {
            throw new RuntimeException('Tidak dapat membuka file CSV.');
        }

        $total = $success = $failed = $skipped = 0;
        $errors = [];
        $rows = [];
        $seen = [];
        $firstLine = [];
        $line = 0;
        $now = now();

        try {
            $buffer = [];
            $first = fgetcsv($handle);

            if ($first !== false && !$this->isHeaderRow($first)) {
                $buffer[] = $first;
            }

            while (true) {
                $row = $buffer !== [] ? array_shift($buffer) : fgetcsv($handle);

                if ($row === false) {
                    break;
                }

                $line++;
                $total++;

                [$number, $sku, $qty, $price] = array_pad($row, 4, null);

                $number = is_string($number) ? trim($number) : $number;
                $sku = is_string($sku) ? trim($sku) : $sku;

                $reason = match (true) {
                    blank($number) => 'Order number wajib diisi.',
                    isset($seen[$number]) || isset($existing[$number])
                    => (isset($firstLine[$number])
                        ? "Order number sudah ada (duplikat; pertama di baris {$firstLine[$number]})."
                        : 'Order number sudah ada (duplikat).'),
                    blank($sku) => 'SKU wajib diisi.',
                    !is_numeric($qty) => 'Qty harus berupa angka.',
                    (float) $qty <= 0 => 'Qty harus lebih dari 0.',
                    !is_numeric($price) => 'Price harus berupa angka.',
                    (float) $price < 0 => 'Price tidak boleh negatif.',
                    default => null,
                };

                if ($reason !== null) {
                    $failed++;
                    $errors["Baris $line"] = $reason;
                    continue;
                }

                $rows[] = [
                    'order_number' => $number,
                    'sku' => $sku,
                    'qty' => $qty,
                    'price' => $price,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $seen[$number] = true;
                $firstLine[$number] = $line;
                $success++;

                if (count($rows) >= 500) {
                    $skipped += count($rows) - Order::insertOrIgnore($rows);
                    $rows = [];
                }
            }
        } finally {
            fclose($handle);
        }

        if ($rows !== []) {
            $skipped += count($rows) - Order::insertOrIgnore($rows);
        }

        return compact('total', 'success', 'failed', 'errors');
    }

    private function isHeaderRow(array $row): bool
    {
        $first = strtolower(trim(ltrim((string) ($row[0] ?? ''), "\xEF\xBB\xBF")));

        return $first === 'order_number';
    }
}
