<?php

if (session_status() === PHP_SESSION_NONE) { session_start(); }


if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar','en'], true)) {
  $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'ar';
$rtl  = ($lang === 'ar');
$dir  = $rtl ? 'rtl' : 'ltr';


function t($key){
  global $lang;
  static $dict = [
    'ar' => [
      
      'app_title'        => 'نظام الإضاءة الذكية',
      'dashboard'        => 'لوحة التحكم',
      'signed_in_as'     => 'مسجّل الدخول',
      'logout'           => 'خروج',
      'lang_toggle'      => 'English',
      'theme_dark'       => 'الوضع الداكن',
      'theme_light'      => 'الوضع الفاتح',
      'copyright'        => 'نظام الإضاءة الذكية',

     
      'map_live'         => 'الخريطة الحية',
      'search_ph'        => 'ابحث باسم العمود أو الرمز أو المنطقة',
      'auto_refresh_hint'=> 'تحديث تلقائي كل 5 ثوانٍ — جاهز للترقية إلى WebSockets/MQTT.',

      
      'kpi_total'        => 'إجمالي الأعمدة',
      'kpi_on'           => 'قيد التشغيل (ON)',
      'kpi_dim'          => 'تعتيم (DIM)',
      'kpi_off'          => 'متوقف (OFF)',

      
      'filter_all'       => 'الكل',
      'filter_on'        => 'تشغيل (ON)',
      'filter_dim'       => 'تعتيم (DIM)',
      'filter_off'       => 'متوقف (OFF)',
      'filter_auto'      => 'وضع تلقائي (AUTO)',
      'filter_manual'    => 'وضع يدوي (MANUAL)',

     
      'quick_actions'    => 'التحكم السريع',
      'refresh'          => 'تحديث',
      'simulator'        => 'محاكي الحساسات',
      'select_lamp'      => 'اختر العمود',
      'motion_event'     => 'حدث حركة',
      'lux_placeholder'  => 'شدة الإضاءة (Lux)',
      'set_lux'          => 'تعيين Lux',
      'apply'            => 'تطبيق',

    
      'recent_events'    => 'آخر الأحداث',
      'th_id'            => '#',
      'th_lamp'          => 'العمود',
      'th_type'          => 'النوع',
      'th_source'        => 'المصدر',
      'th_time'          => 'الوقت',

     
      'lamps_grid'       => 'شبكة الأعمدة',
      'tip_ctrl_click'   => 'نصيحة: اضغط',
      'tip_ctrl_key'     => 'Ctrl',
      'tip_ctrl_tail'    => '+ النقر على الصف يفتح التحكم السريع.',
      'col_id'           => 'ID',
      'col_code'         => 'الرمز',
      'col_name'         => 'الاسم',
      'col_zone'         => 'المنطقة',
      'col_status'       => 'الحالة',
      'col_mode'         => 'الوضع',
      'col_brightness'   => 'السطوع',
      'col_actions'      => 'إجراءات',
      'btn_control'      => 'تحكم',

     
      'ph_brightness'    => 'السطوع %',
      'region_label'     => 'المنطقة',

      'dt_search'        => 'بحث:',
      'dt_length'        => 'أظهر MENU',
      'dt_info'          => 'عرض START إلى END من TOTAL',
      'dt_empty'         => 'لا توجد بيانات',
      'dt_zero'          => 'لا توجد نتائج مطابقة',
      'dt_prev'          => 'السابق',
      'dt_next'          => 'التالي'


    ],
    'en' => [
     
      'app_title'        => 'Smart Street Lighting',
      'dashboard'        => 'Dashboard',
      'signed_in_as'     => 'Signed in as',
      'logout'           => 'Logout',
      'lang_toggle'      => 'العربية',
      'theme_dark'       => 'Dark mode',
      'theme_light'      => 'Light mode',
      'copyright'        => 'Smart Street Lighting',

      'map_live'         => 'City Map',
      'search_ph'        => 'Search zone, lamp, or code',
      'auto_refresh_hint'=> 'Auto refresh every 5s — ready for WebSockets/MQTT.',

     
      'kpi_total'        => 'Total Lamps',
      'kpi_on'           => 'On (ON)',
      'kpi_dim'          => 'Dim (DIM)',
      'kpi_off'          => 'Off (OFF)',

      'filter_all'       => 'All',
      'filter_on'        => 'On (ON)',
      'filter_dim'       => 'Dim (DIM)',
      'filter_off'       => 'Off (OFF)',
      'filter_auto'      => 'Auto (AUTO)',
      'filter_manual'    => 'Manual (MANUAL)',

     
      'quick_actions'    => 'Quick Actions',
      'refresh'          => 'Refresh',
      'simulator'        => 'Sensor Simulator',
      'select_lamp'      => 'Select Lamp',
      'motion_event'     => 'Motion Event',
      'lux_placeholder'  => 'Ambient Lux (e.g., 30)',
      'set_lux'          => 'Set Lux',
      'apply'            => 'Apply',

     
      'recent_events'    => 'Recent Events',
      'th_id'            => '#',
      'th_lamp'          => 'Lamp',
      'th_type'          => 'Type',
      'th_source'        => 'Source',
      'th_time'          => 'At',

      
      'lamps_grid'       => 'Lamps Grid',
      'tip_ctrl_click'   => 'Tip:',
      'tip_ctrl_key'     => 'Ctrl',
      'tip_ctrl_tail'    => '+ click row for quick control.',
      'col_id'           => 'ID',
      'col_code'         => 'Code',
      'col_name'         => 'Name',
      'col_zone'         => 'Zone',
      'col_status'       => 'Status',
      'col_mode'         => 'Mode',
      'col_brightness'   => 'Brightness',
      'col_actions'      => 'Actions',
      'btn_control'      => 'Control',

     
      'ph_brightness'    => 'Brightness %',
      'region_label'     => 'Zone',

      
      'dt_search'        => 'Search:',
      'dt_length'        => 'Show MENU',
      'dt_info'          => 'Showing START to END of TOTAL',
      'dt_empty'         => 'No data available',
      'dt_zero'          => 'No matching records found',
      'dt_prev'          => 'Prev',
      'dt_next'          => 'Next'
    ]
  ];
  return $dict[$lang][$key] ?? $key;
}