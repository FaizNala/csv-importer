import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

type Order = { id: number; order_number: string; sku: string; qty: number; price: number };
type Result = { total: number; success: number; failed: number; errors: Record<string, string> };

export default function OrderIndex({ orders, result }: { orders: Order[]; result: Result | null }) {
    return (
        <>
            <Head title="Daftar Order" />
            <div className="w-full p-6">
                <div className="mb-4 flex items-center justify-between">
                    <h1 className="text-2xl font-semibold">Daftar Order</h1>
                    <Button asChild>
                        <Link href="/orders/import">Import CSV</Link>
                    </Button>
                </div>

                {result && (
                    <div className="mb-4 rounded border bg-neutral-50 p-4 dark:bg-neutral-900">
                        <p>
                            <strong>Total:</strong> {result.total} &nbsp;|&nbsp; <strong>Berhasil:</strong>{' '}
                            {result.success} &nbsp;|&nbsp; <strong>Gagal:</strong> {result.failed}
                        </p>
                        {Object.entries(result.errors).map(([row, reason]) => (
                            <p key={row} className="text-sm text-red-600">
                                {row} - {reason}
                            </p>
                        ))}
                    </div>
                )}

                <div className="overflow-x-auto rounded border">
                    <table className="w-full border-collapse text-sm">
                        <thead>
                            <tr className="border-b bg-neutral-50 text-left dark:bg-neutral-900">
                                <th className="px-4 py-2">Order Number</th>
                                <th className="px-4 py-2">SKU</th>
                                <th className="px-4 py-2 text-right">Qty</th>
                                <th className="px-4 py-2 text-right">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            {orders.map((o) => (
                                <tr key={o.id} className="border-b">
                                    <td className="px-4 py-2">{o.order_number}</td>
                                    <td className="px-4 py-2">{o.sku}</td>
                                    <td className="px-4 py-2 text-right">{Number(o.qty).toLocaleString('id-ID')}</td>
                                    <td className="px-4 py-2 text-right">{Number(o.price).toLocaleString('id-ID')}</td>
                                </tr>
                            ))}
                            {orders.length === 0 && (
                                <tr>
                                    <td colSpan={4} className="px-4 py-4 text-center text-neutral-500">
                                        Belum ada order.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </>
    );
}