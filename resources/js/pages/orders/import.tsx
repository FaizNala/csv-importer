import { Head, router } from '@inertiajs/react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

export default function OrderImport() {
    const [file, setFile] = useState<File | null>(null);
    const [processing, setProcessing] = useState(false);

    function submit(e: React.FormEvent) {
        e.preventDefault();
        if (!file) return;
        setProcessing(true);
        router.post('/orders/import', { file }, {
            forceFormData: true,
            onFinish: () => setProcessing(false),
        });
    }

    return (
        <>
            <Head title="Import Orders" />
            <div className="mx-auto max-w-xl p-6">
                <h1 className="mb-4 text-2xl font-semibold">Import Pesanan</h1>
                <form onSubmit={submit} className="flex flex-col gap-4">
                    <div>
                        <Label htmlFor="file">File CSV</Label>
                        <Input
                            id="file"
                            type="file"
                            accept=".csv"
                            required
                            onChange={(e) => setFile(e.target.files?.[0] ?? null)}
                        />
                    </div>
                    <Button type="submit" disabled={processing}>
                        {processing ? 'Importing...' : 'Import'}
                    </Button>
                </form>
            </div>
        </>
    );
}