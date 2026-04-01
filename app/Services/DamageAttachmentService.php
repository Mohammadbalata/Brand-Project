<?php


namespace App\Services;

use App\Models\DamageAttachment;
use App\Models\DamageReport;
use Illuminate\Support\Facades\Storage;

class DamageAttachmentService
{
    public function handleAll(DamageReport $report, $files, $replace = false)
    {
        $this->handleSingle($report, $files, 'before_damage_image', $replace);
        $this->handleSingle($report, $files, 'after_damage_image', $replace);
        $this->handleMultiple($report, $files, 'ownership_documents', $replace);
    }

    private function handleSingle($report, $files, $key, $replace)
    {
        if (!$files->hasFile($key)) return;

        $file = $files->file($key);
        $path = $file->store($key);

        $this->store($report, $path, $file->getClientMimeType(), $key);

        if ($replace) {
            $this->deleteOld($report, $key, $path);
        }
    }

    private function handleMultiple($report, $files, $key, $replace)
    {
        if (!$files->hasFile($key)) return;

        foreach ($files->file($key) as $file) {
            $path = $file->store($key);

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
