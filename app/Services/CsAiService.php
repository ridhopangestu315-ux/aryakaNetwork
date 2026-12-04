<?php

namespace App\Services;

class CsAiService
{
    public function __construct(private readonly SiteConfigService $siteConfig)
    {
    }

    public function buildReply(string $questionText): string
    {
        $ai = $this->siteConfig->getAiSettings();
        $q = mb_strtolower(trim($questionText));
        $ansAlat = $ai['ansAlat'] ?: SiteConfigService::DEFAULT_AI_SETTINGS['ansAlat'];
        $alatSuffix = ' ' . $ansAlat;

        if (preg_match('/(alat|modem|ont|router|pinjam)/i', $q)) {
            return $ansAlat;
        }
        if (preg_match('/(harga|biaya|tarif|rp)/i', $q)) {
            return $ai['ansHarga'] . $alatSuffix;
        }
        if (preg_match('/(area|coverage|tercover|lokasi|bekasi)/i', $q)) {
            return $ai['ansCoverage'] . $alatSuffix;
        }
        if (preg_match('/(daftar|pasang|registrasi)/i', $q)) {
            return $ai['ansDaftar'] . $alatSuffix;
        }
        if (preg_match('/(paket|mbps|lite|plus|pro)/i', $q)) {
            return $ai['ansPaket'] . $alatSuffix;
        }

        return $ai['ansPaket'] . ' ' . $ai['ansHarga'] . $alatSuffix;
    }
}
