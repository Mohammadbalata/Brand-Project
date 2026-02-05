<?php

namespace App\Services;

class CitizenProfileService
{

    public function getCitizenProfile($citizen)
    {
        return jsonResponse(true, 'تم الحصول على الملف الشخصي بنجاح', 200, $citizen);
    }

    public function updateCitizenProfile($citizen, $data)
    {
        $citizen->update($data);
        return jsonResponse(true, 'تم تحديث الملف الشخصي بنجاح', 200, $citizen);
    }
}