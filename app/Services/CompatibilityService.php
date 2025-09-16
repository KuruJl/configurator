<?php

namespace App\Services;

use App\Models\Component;

class CompatibilityService
{
    public function checkAssembly(array $components): array
    {


        $errors = [];

        $cpu = $this->findComponentByCategory($components, 'processory'); 
        $motherboard = $this->findComponentByCategory($components, 'materinskie-platy');
        $ram = $this->findComponentByCategory($components, 'operativnaia-pamiat');
        $gpu = $this->findComponentByCategory($components, 'videokarty'); 
        $psu = $this->findComponentByCategory($components, 'bloki-pitaniia'); 
        $case = $this->findComponentByCategory($components, 'korpusa'); 


        if ($cpu && $motherboard) {
            $errors = array_merge($errors, $this->checkCpuAndMotherboard($cpu, $motherboard));
        }

        if ($ram && $motherboard) {
            $errors = array_merge($errors, $this->checkRamAndMotherboard($ram, $motherboard));
        }
        if ($gpu && $psu) {
            $errors = array_merge($errors, $this->checkGpuAndPsu($gpu, $psu));
        }

        // --- НОВАЯ ПРОВЕРКА: GPU + Case ---
        if ($gpu && $case) {
            $errors = array_merge($errors, $this->checkGpuAndCase($gpu, $case));
        }
        if ($gpu && $motherboard) {
            $errors = array_merge($errors, $this->checkGpuAndMotherboard($gpu, $motherboard));
        }
        return $errors;
    }

    protected function getSpec(Component $component, string $key)
{
    $specs = $component->specifications;
    // Если specifications - это строка, декодируем ее
    if (is_string($specs)) {
        $specs = json_decode($specs, true);
    }
    // Используем null coalescing operator для безопасности
    return $specs[$key] ?? null;
}

protected function checkGpuAndMotherboard(Component $gpu, Component $motherboard): array
{
    $errors = [];

    // Предполагаемые названия характеристик. ЗАМЕНИ ИХ НА РЕАЛЬНЫЕ ИЗ ТВОЕЙ БД.
    $gpuInterface = $this->getSpec($gpu, 'Интерфейс подключения');
    $motherboardPcieSlots = $this->getSpec($motherboard, 'Слоты PCIe x16');

    if ($motherboardPcieSlots === null) {
        // Если такой характеристики у мат. платы нет, это странно, но мы не можем вынести вердикт.
        // Можно добавить ошибку о неполных данных, если хочешь.
        return $errors;
    }

    // Простая проверка: есть ли в описании слотов упоминание "x16".
    if (!str_contains(strtolower($motherboardPcieSlots), 'x16')) {
        $errors[] = "Несовместимость: на материнской плате не найден слот PCI-E x16 для установки видеокарты.";
    } else {
        // --- Продвинутая проверка (хорошо для диплома) ---
        // Если основной слот найден, сравним версии
        $gpuVersion = (float) filter_var($gpuInterface, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $mbVersionText = explode(' ', $motherboardPcieSlots)[2] ?? '0.0'; // Пытаемся извлечь версию из строки "1 x PCIe 5.0 ..."
        $mbVersion = (float) filter_var($mbVersionText, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        
        if ($gpuVersion > 0 && $mbVersion > 0 && $gpuVersion > $mbVersion) {
            // Это не ошибка, а ПРЕДУПРЕЖДЕНИЕ. Мы можем его добавить в отдельный массив.
            // Но для простоты пока добавим в ошибки.
            $errors[] = "Предупреждение: видеокарта с интерфейсом PCIe {$gpuVersion} будет работать в режиме PCIe {$mbVersion} на данной материнской плате, что может незначительно снизить производительность.";
        }
    }
    
    return $errors;
}
    protected function checkGpuAndPsu(Component $gpu, Component $psu): array
    {
        $errors = [];
        // Получаем числовые значения из строк типа "750 Вт"
        $gpuRecommendedPsu = (int) filter_var($this->getSpec($gpu, 'Рекомендуемый блок питания'), FILTER_SANITIZE_NUMBER_INT);
        $psuPower = (int) filter_var($this->getSpec($psu, 'Мощность (номинал)'), FILTER_SANITIZE_NUMBER_INT);

        if ($gpuRecommendedPsu > 0 && $psuPower > 0 && $psuPower < $gpuRecommendedPsu) {
            $errors[] = "Несовместимость: мощность блока питания ({$psuPower} Вт) меньше, чем рекомендуется для видеокарты ({$gpuRecommendedPsu} Вт).";
        }
        return $errors;
    }

    protected function checkGpuAndCase(Component $gpu, Component $case): array
    {
        $errors = [];
        $gpuLength = (int) filter_var($this->getSpec($gpu, 'Длина видеокарты'), FILTER_SANITIZE_NUMBER_INT);
        $caseMaxGpuLength = (int) filter_var($this->getSpec($case, 'Максимальная длина устанавливаемой видеокарты'), FILTER_SANITIZE_NUMBER_INT);

        if ($gpuLength > 0 && $caseMaxGpuLength > 0 && $gpuLength > $caseMaxGpuLength) {
            $errors[] = "Несовместимость: видеокарта длиной {$gpuLength} мм не поместится в корпус (макс. длина {$caseMaxGpuLength} мм).";
        }
        return $errors;
    }

    protected function checkCpuAndMotherboard(Component $cpu, Component $motherboard): array
    {
        $errors = [];
        
        $cpuSocket = $this->getSpec($cpu, 'Сокет');
        $motherboardSocket = $this->getSpec($motherboard, 'Сокет');
        
        if (!$cpuSocket || !$motherboardSocket) {
            $errors[] = "Не удалось определить сокет для процессора или материнской платы.";
            return $errors;
        }

        if ($cpuSocket !== $motherboardSocket) {
            $errors[] = "Несовместимость: сокет процессора ({$cpuSocket}) не совпадает с сокетом материнской платы ({$motherboardSocket}).";
        }

        return $errors;
    }

    protected function checkRamAndMotherboard(Component $ram, Component $motherboard): array
    {
        $errors = [];

        $ramType = $this->getSpec($ram, 'Тип памяти');
        $motherboardRamType = $this->getSpec($motherboard, 'Тип поддерживаемой памяти');
        
        if (!$ramType || !$motherboardRamType) {
            $errors[] = "Не удалось определить тип памяти для RAM или материнской платы.";
            return $errors;
        }

        if (!str_contains($motherboardRamType, $ramType)) {
            $errors[] = "Несовместимость: тип оперативной памяти ({$ramType}) не поддерживается материнской платой (поддерживает: {$motherboardRamType}).";
        }

        return $errors;
    }
        
    protected function findComponentByCategory(array $components, string $categorySlug): ?Component
    {
        foreach ($components as $component) {
            // --- УПРОЩЕННАЯ И БОЛЕЕ НАДЕЖНАЯ ПРОВЕРКА ---
            // Мы теперь уверены, что категория всегда есть, поэтому просто проверяем slug
            if (isset($component->category) && $component->category->slug === $categorySlug) {
                return $component;
            }
        }
        return null;
    }
}