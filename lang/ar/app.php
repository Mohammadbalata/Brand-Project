<?php

return [

    //Resources Labels
    'user' => 'مستخدم',
    'users' => 'المستخدمون',
    'citizen' => 'مواطن',
    'citizens' => 'المواطنون',
    'neighborhood' => 'الحي',
    'neighborhoods' => 'الأحياء',
    'neighborhood_name' => 'اسم الحي',
    'neighborhood_name_en' => 'اسم الحي بالإنجليزية',

    'field_team' => 'فريق ميداني',
    'field_teams' => 'فرق ميدانية',
    'members' => 'الأعضاء',
    'field_task' => 'مهام ميدانية',
    'field_tasks' => 'مهام ميدانية',
    'add_member' => 'إضافة عضو',
    'remove_member' => 'إزالة عضو',
    'field_report' => 'تقرير ميداني',
    'field_reports' => 'تقارير ميدانية',
    'feild_team_name' => 'اسم الفريق',
    'activated_at' => 'تم التفعيل في',
    'activated_by' => 'تم التفعيل بواسطة',
    'priority' => 'الاولوية',
    'sla_hours' => 'ساعات SLA',
    'activation_reason' => 'سبب التفعيل',




    'latitude' => 'خط العرض',
    'longitude' => 'خط الطول',
    'damage_report' => 'بلاغ ضرر',
    'damage_reports' => 'بلاغات ضرر',
    'address' => 'العنوان',
    'landmark' => 'العنوان المميز',
    'description' => 'الوصف',
    'status' => 'الحالة',
    'initial_damage_level' => 'مستوى الضرر الأولي',
    'damage_details' => 'تفاصيل الضرر',
    'member_role' => 'عضو',
    'leader_role' => 'قائد',
    'member' => 'العضو',
    'id' => 'الرقم',
    'name' => 'الاسم الكامل',
    'email' => 'البريد الإلكتروني',
    'password' => 'كلمة المرور',
    'is_active' => 'نشط',
    'roles' => 'الأدوار',
    'role' => 'الدور',
    'created_at' => 'تاريخ الإنشاء',
    'deleted_at' => 'تاريخ الحذف',
    'updated_at' => 'تاريخ التحديث',
    'restored_at' => 'تاريخ الاسترجاع',
    'submitted' => 'مرسل',
    'in_progress' => 'قيد التنفيذ',
    'completed' => 'منجز',
    'pending' => 'قيد الانتظار',
    'national_id_verified' => 'الرقم الوطني موثق',
    'questions_verified' => 'أسئلة التحقق موثقة',
    'verified' => 'موثوق',
    'unverified' => 'غير موثوق',
    'alive' => 'حي',
    'dead' => 'ميت',
    'male' => 'ذكر',
    'female' => 'أنثى',
    'single' => 'أعزب',
    'married' => 'متزوج',
    'divorced' => 'مطلق',
    'widowed' => 'أرمل',
    'notes' => 'الملاحظات',
    'note' => 'الملاحظة',
    'added_by' => 'أضيف بواسطة',




    'report_code' => 'رمز البلاغ',
    'low' => 'منخفض',
    'medium' => 'متوسط',
    'high' => 'عالي',
    'very_high' => 'عالي جدا',
    'critical' => 'حرج',
    'very_critical' => 'حرج جدا',


    'none' => 'لا شيء',

    'active' => 'نشط',
    'inactive' => 'غير نشط',
    'password_edit_hint' => 'اتركه فارغًا للاحتفاظ بكلمة المرور الحالية',


    'high_priority' => 'أولوية عالية',
    'medium_priority' => 'أولوية متوسطة',
    'low_priority' => 'أولوية منخفضة',


    'national_id' => 'رقم الهوية',
    'full_name' => 'الاسم الكامل',
    'avatar' => 'الصورة الشخصية',
    'phone_number' => 'رقم الهاتف',
    'whatsapp_number' => 'رقم واتس آب',
    'mother_name' => 'اسم الأم',
    'family_members_number' => 'عدد أفراد الأسرة',
    'place_of_birth' => 'مكان الميلاد',
    'country' => 'الدولة',
    'date_of_birth' => 'تاريخ الميلاد',
    'gender' => 'النوع',
    'marital_status' => 'الحالة الاجتماعية',
    'status' => 'الحالة',
    'verification_status' => 'حالة التحقق',
    'member_added_successfully' => 'تمت اضافة العضو',
    'add_member_modal_heading' => 'إضافة عضو للفريق',
    'add_member_modal_submit_action_label' => 'إضافة عضو',
    'activate_field_task' => 'تفعيل المهمة الميدانية',
    'activate_field_task_modal_heading' => 'تفعيل المهمة الميدانية',
    'activate_field_task_modal_submit_action_label' => 'تفعيل المهمة الميدانية',

    'member_removed_successfully' => 'تمت إزالة العضو',
    'remove_member_modal_heading' => 'إزالة عضو من الفريق',
    'remove_member_modal_submit_action_label' => 'إزالة عضو',
    'field_task_activated_successfully' => 'تم تفعيل المهمة الميدانية بنجاح',
    // Notifications Messages
    'database_notifications' => [
        'team_member_added_title' => 'تمت إضافتك إلى فريق ميداني',
        'team_member_added_body'  => 'تمت إضافتك بنجاح إلى فريق :team. يمكنك الآن البدء بتنفيذ المهام الموكلة إليك.',
        'field_task_assigned_to_team' => 'تم تعيين مهمة ميدانية جديدة',
        'field_task_assigned_to_team_body' => 'تم تعيين مهمة ميدانية جديدة برمز البلاغ :reprot_code إلى فريقك.',
    ],



    //Api Labels


];
