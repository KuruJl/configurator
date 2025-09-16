<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Component;
use Illuminate\Support\Str;

class ComponentSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        Manufacturer::truncate();
        Component::truncate();

        // Наш главный "словарь" производителей. Он должен быть максимально полным.
        // Я добавил еще несколько вариантов.
        $knownManufacturers = [
            '1STPLAYER', 'A4Tech', 'ABR technology', 'Accord', 'ACD', 'Acer', 'ADATA',
            'Advantech', 'AeroCool', 'AFOX', 'AGI', 'Akasa', 'Alseye', 'AMD', 'Apacer', 'APNX',
            'Arctic', 'ARDOR GAMING', 'ASRock', 'ASUS', 'AORUS', 'Azerty', 'AZZA',
            'BaseTech', 'be quiet!', 'Biostar', 'Bloody', 'CBR', 'Chieftec', 'ColorFul',
            'Cooler Master', 'CoolerMaster', 'Corsair', 'Cougar', 'Crown', 'Crucial',
            'Dahua', 'DarkFlash', 'DEEPCOOL', 'Dell', 'DEXP', 'Digma', 'Enermax',
            'Esonic', 'ExeGate', 'Formula', 'Foxconn', 'Foxline', 'Fractal Design', 'FSP',
            'G.Skill', 'Gainward', 'GAMDIAS', 'GameMax', 'GamerStorm', 'Geometric Future',
            'GIGABYTE', 'GiNZZU', 'High Power', 'Hikvision', 'HIPER', 'HP', 'HyperX',
            'Intel', 'Inno3D', 'InWin', 'Iron Pride', 'JONSBO', 'KFA2', 'KingPrice',
            'KingSpec', 'Kingston', 'KIOXIA', 'Lamptron', 'LG', 'Lian Li', 'LinkWorld',
            'Matrox', 'MaxSun', 'Micron', 'Montech', 'MSI', 'Neo Forza', 'Netac',
            'Noctua', 'NVIDIA', 'nVidia', 'NZXT', 'Ocypus', 'OCPC Gaming', 'Oklick',
            'Palit', 'Patriot', 'PCCooler', 'Phanteks', 'PHANTEKS', 'PNY', 'PowerCase',
            'PowerColor', 'Powerman', 'QDION', 'QUMO', 'RAIJINTEK', 'Raskat', 'Razer',
            'Redragon', 'Safe SSD', 'Samsung', 'Sapphire', 'Seagate', 'Sharkoon',
            'Silicon Power', 'SilverStone', 'Sinotex', 'Smartbuy', 'Soeyi', 'Solidigm',
            'SteelSeries', 'SunWind', 'Super Flower', 'Synology', 'Tammuz', 'Team Group',
            'Thermaltake', 'Toshiba', 'Transcend', 'Valkyrie', 'ViewSonic', 'WD',
            'Western Digital', 'WIZMAX', 'XASTRA', 'Xilence', 'Xiaomi', 'XPG', 'ZALMAN',
            'Zotac',
        ];
        
        // --- Добавь сюда все твои файлы ---
        $sources = [
            ['file' => 'gpus_dns_with_specs.json', 'category_name' => 'Видеокарты', 'type' => 'component'],
            ['file' => 'cpus_dns_with_specs.json', 'category_name' => 'Процессоры', 'type' => 'component'],
            ['file' => 'motherboards_dns_with_specs.json', 'category_name' => 'Материнские платы', 'type' => 'component'],
            ['file' => 'ram_dns_with_specs.json', 'category_name' => 'Оперативная память', 'type' => 'component'],
            ['file' => 'cases_dns_with_specs.json', 'category_name' => 'Корпуса', 'type' => 'component'],
            ['file' => 'psu_dns_with_specs.json', 'category_name' => 'Блоки питания', 'type' => 'component'],
            ['file' => 'culer_dns_with_specs.json', 'category_name' => 'Кулеры для процессора', 'type' => 'component'],
            ['file' => 'ssd_m2_dns_with_specs.json', 'category_name' => 'M.2 SSD накопители', 'type' => 'component'],
            ['file' => 'ssd_sata_dns_with_specs.json', 'category_name' => 'SATA SSD накопители', 'type' => 'component'],
        ];

        foreach ($sources as $source) {
            $this->command->info("Импортируем файл: {$source['file']}");

            $path = storage_path("app/data/{$source['file']}");
            if (!File::exists($path)) {
                $this->command->error("Файл не найден: {$source['file']}");
                continue;
            }

            $components = json_decode(File::get($path), true);
            $category = Category::firstOrCreate([
                'name' => $source['category_name'],
                'slug' => Str::slug($source['category_name']),
                'type' => $source['type']
            ]);

            foreach ($components as $componentData) {
                if (empty($componentData['name']) || empty($componentData['specifications'])) continue;

                // --- ФИНАЛЬНАЯ ЛОГИКА ОПРЕДЕЛЕНИЯ ПРОИЗВОДИТЕЛЯ ---
                $manufacturerName = 'Unknown'; // Имя по умолчанию
                
                // Проходим по нашему словарю производителей
                foreach ($knownManufacturers as $knownMan) {
                    // stripos - ищет подстроку без учета регистра (GIGABYTE найдет gigabyte)
                    if (stripos($componentData['name'], $knownMan) !== false) {
                        // Особый случай для Western Digital
                        if ($knownMan === 'WD') $knownMan = 'Western Digital';
                        
                        $manufacturerName = $knownMan;
                        break; // Нашли первого, выходим
                    }
                }
                // --- КОНЕЦ ФИНАЛЬНОЙ ЛОГИКИ ---

                $manufacturer = Manufacturer::firstOrCreate(['name' => $manufacturerName]);

                Component::create([
                    'name' => $componentData['name'],
                    'price' => $componentData['price'],
                    'dns_link' => $componentData['link'],
                    'category_id' => $category->id,
                    'manufacturer_id' => $manufacturer->id,
                    'specifications' => is_array($componentData['specifications'])
                    ? $componentData['specifications']
                    : json_decode($componentData['specifications'], true),                ]);
            }
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->command->info('Импорт данных успешно завершен!');
    }
}