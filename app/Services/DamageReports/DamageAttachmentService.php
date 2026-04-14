<?php


namespace App\Services\DamageReports;

use App\Models\DamageAttachment;
use App\Models\DamageReport;
use Illuminate\Support\Facades\Storage;

class DamageAttachmentService
{
    public function handleAll(DamageReport $report, $request, $replace = false)
    {
        $this->handleSingle($report, $request, 'before_damage_image', 'before_damage_images', $replace);
        $this->handleSingle($report, $request, 'after_damage_image', 'after_damage_images', $replace);
        $this->handleMultiple($report, $request, 'ownership_documents', 'ownership_documents', false);
    }

    private function handleSingle($report, $request, $key, $folder, $replace)
    {
        if (!$request->hasFile($key)) return;

        $file = $request->file($key);
        $path = $file->store($folder, config('filesystems.default'));

        $this->store($report, $path, $file->getClientMimeType(), $key);

        if ($replace) {
            $this->deleteOld($report, $key, $path);
        }
    }

    private function handleMultiple($report, $request, $key, $folder, $replace)
    {
        if (!$request->hasFile($key)) return;

        foreach ($request->file($key) as $file) {
            $path = $file->store($folder, config('filesystems.default'));

            $this->store($report, $path, $file->getClientMimeType(), $key);
        }

        if ($replace) {
            $this->deleteOld($report, $key);
        }
    }

    private function store($report, $path, $type, $category)
    {
        DamageAttachment::create([
            'damage_report_id' => $report->id,
            'file_path' => $path,
            'file_url' => url(Storage::url($path)),
            'file_type' => $type,
            'category' => $category,
        ]);
    }

    private function deleteOld($report, $category, $excludePath = null)
    {
        $report->damageAttachments()
            ->where('category', $category)
            ->when($excludePath, fn($q) => $q->where('file_path', '!=', $excludePath))
            ->get()
            ->each(function ($file) {
                Storage::delete($file->file_path);
                $file->delete();
            });
    }
}
