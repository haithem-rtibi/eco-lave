<?php

namespace App\Helpers;

class TunisiaGeography
{
    /**
     * Get all 24 Tunisian Governorates with key delegations.
     */
    public static function getWilayasWithDelegations(): array
    {
        return [
            'Tunis' => [
                'Tunis Ville', 'La Marsa', 'Carthage', 'Sidi Bou Said', 'Le Kram', 'La Goulette',
                'El Menzah', 'El Omrane', 'El Omrane Supérieur', 'Mutuelleville', 'Bab Souika',
                'Bab Bhar', 'Cité El Khadra', 'Djebel Jelloud', 'El Kabaria', 'Sidi Hassine',
                'Ezzouhour', 'Hraïria', 'Séjoumi', 'Le Bardo', 'El Ouardia'
            ],
            'Ariana' => [
                'Ariana Ville', 'La Soukra', 'Raoued', 'Ennasr', 'Menzah', 'Kalâat el-Andalous',
                'Sidi Thabet', 'Ettadhamen', 'Mnihla'
            ],
            'Ben Arous' => [
                'Ben Arous', 'Megrine', 'Radès', 'Ezzahra', 'Hammam Lif', 'Hammam Chott',
                'Bou Mhel el-Bassatine', 'El Mourouj', 'Fouchana', 'Mohamedia', 'Mornag'
            ],
            'Manouba' => [
                'Manouba', 'Den Den', 'Douar Hicher', 'Oued Ellil', 'Tebourba', 'Djedeida',
                'El Battan', 'Borj El Amri', 'Mornaguia'
            ],
            'Nabeul' => [
                'Nabeul', 'Hammamet', 'Dar Chaabane El Fehri', 'Béni Khiar', 'Korba', 'Menzel Temime',
                'Kelibia', 'El Haouaria', 'Takelsa', 'Soliman', 'Menzel Bouzelfa', 'Béni Khalled',
                'Grombalia', 'Bou Argoub'
            ],
            'Zaghouan' => [
                'Zaghouan', 'Zriba', 'Bir Mcherga', 'El Fahs', 'Nadhour', 'Saouaf'
            ],
            'Bizerte' => [
                'Bizerte Nord', 'Bizerte Sud', 'Zarzouna', 'Menzel Bourguiba', 'Tinja', 'Mateur',
                'Ghar El Melh', 'Ras Jebel', 'Raf Raf', 'El Alia', 'Sejnane', 'Joumine'
            ],
            'Béja' => [
                'Béja Nord', 'Béja Sud', 'Amdoun', 'Nefza', 'Téboursouk', 'Testour', 'Goubellat', 'Medjez el-Bab'
            ],
            'Jendouba' => [
                'Jendouba', 'Jendouba Nord', 'Bou Salem', 'Tabarka', 'Aïn Draham', 'Fernana',
                'Ghardimaou', 'Oued Meliz'
            ],
            'Le Kef' => [
                'Le Kef Est', 'Le Kef Ouest', 'Dahmani', 'Tajerouine', 'Kalâat Khasba', 'Nebeur',
                'Sakiet Sidi Youssef', 'Sers'
            ],
            'Siliana' => [
                'Siliana Nord', 'Siliana Sud', 'Bou Arada', 'Gaâfour', 'El Krib', 'Makthar',
                'Rouhia', 'Bargou', 'Kesra'
            ],
            'Sousse' => [
                'Sousse Ville', 'Sousse Jawhara', 'Sousse Riadh', 'Sousse Médina', 'Hammam Sousse',
                'Akouda', 'Kalâa Kebira', 'Kalâa Seghira', 'Kantaoui', 'Enfidha', 'Bouficha',
                'Hergla', 'Msaken', 'Ksibet Thrayet', 'Zaouiet Sousse'
            ],
            'Monastir' => [
                'Monastir', 'Sahline', 'Skanes', 'Téboulba', 'Ksar Hellal', 'Moknine', 'Jemmal',
                'Bekalta', 'Sayada-Lamta-Bou Hajar', 'Ksibet el-Médiouni', 'Zéramdine'
            ],
            'Mahdia' => [
                'Mahdia', 'Rejiche', 'Ksour Essef', 'Chebba', 'El Jem', 'Bou Merdes', 'Souassi', 'Sidi Alouane'
            ],
            'Sfax' => [
                'Sfax Ville', 'Sfax Ouest', 'Sfax Sud', 'Sakiet Ezzit', 'Sakiet Eddaïer', 'Thyna',
                'Agareb', 'Jebiniana', 'El Hencha', 'Menzel Chaker', 'Mahres', 'Kerkennah', 'Skhira'
            ],
            'Kairouan' => [
                'Kairouan Nord', 'Kairouan Sud', 'Chebika', 'Sbikha', 'Oueslatia', 'Haffouz',
                'Nasrallah', 'Bou Hajla'
            ],
            'Kasserine' => [
                'Kasserine Nord', 'Kasserine Sud', 'Sbeïtla', 'Fériana', 'Thala', 'Haïdra', 'Majel Bel Abbès'
            ],
            'Sidi Bouzid' => [
                'Sidi Bouzid Ouest', 'Sidi Bouzid Est', 'Jilma', 'Cebbala', 'Bir El Hafey',
                'Sidi Ali Ben Aoun', 'Menzel Bouzaiane', 'Meknassy', 'Regueb'
            ],
            'Gabès' => [
                'Gabès Ville', 'Gabès Ouest', 'Gabès Sud', 'Ghannouch', 'Métouia', 'Mareth', 'El Hamma', 'Matmata'
            ],
            'Médenine' => [
                'Médenine Nord', 'Médenine Sud', 'Djerba Houmt Souk', 'Djerba Midoun', 'Djerba Ajim',
                'Zarzis', 'Ben Gardane', 'Beni Khedache'
            ],
            'Tataouine' => [
                'Tataouine Nord', 'Tataouine Sud', 'Ghomrassen', 'Bir Lahmar', 'Smâr', 'Remada', 'Dehiba'
            ],
            'Gafsa' => [
                'Gafsa Ville', 'Gafsa Sud', 'El Ksar', 'Moularès', 'Redeyef', 'Métlaoui', 'Mdhilla', 'Sened'
            ],
            'Tozeur' => [
                'Tozeur', 'Degache', 'Nefta', 'Tameghza', 'Hazoua'
            ],
            'Kébili' => [
                'Kébili Sud', 'Kébili Nord', 'Souk Lahad', 'Douz Nord', 'Douz Sud', 'Faouar'
            ],
        ];
    }

    /**
     * Get list of Wilaya names.
     */
    public static function getWilayasList(): array
    {
        return array_keys(self::getWilayasWithDelegations());
    }

    /**
     * Check if a wilaya exists among the 24 governorates.
     */
    public static function isValidWilaya(?string $wilaya): bool
    {
        return !empty($wilaya) && array_key_exists($wilaya, self::getWilayasWithDelegations());
    }

    /**
     * Check if delegation belongs to the given wilaya.
     */
    public static function isValidDelegation(?string $wilaya, ?string $delegation): bool
    {
        if (!self::isValidWilaya($wilaya) || empty($delegation)) {
            return false;
        }

        $delegations = self::getWilayasWithDelegations()[$wilaya] ?? [];

        return in_array($delegation, $delegations, true);
    }
}
