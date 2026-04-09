<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteModel extends Model
{
    protected $table = 'settings_web';
    protected $primaryKey = 'id';
    protected $allowedFields = ['web_title', 'web_icon', 'web_logo', 'footer_logo', 'footer_banner', 'web_author', 'web_keywords', 'web_description', 'whatsapp_admin', 'instagram', 'tiktok', 'whatsapp_cs', 'email', 'help_footer_title', 'help_footer_desc', 'help_footer_btn', 'menu_bantuan_title', 'menu_kalkulator_title', 'menu_berita_title', 'footer_description', 'privacy_policy', 'terms_conditions'];

    protected $useAutoIncrement = true;
    
    public function getSettings()
    {
        return $this->first();
    }

}