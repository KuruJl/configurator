<?php

namespace App\Services;

use App\Models\Component;

class CompatibilityService
{
    public function checkAssembly(array $components): array
    {
        $errors = [];

        // --- ИСПРАВЛЕНИЕ ЗДЕСЬ ---
        $cpu = $this->findComponentByCategory($components, 'processory'); // <-- Правильный slug
        // -------------------------

        $motherboard = $this->findComponentByCategory($components, 'materinskie-platy');
        $ram = $this->findComponentByCategory($components, 'operativnaia-pamiat');

        if ($cpu && $motherboard) {
            $errors = array_merge($errors, $this->checkCpuAndMotherboard($cpu, $motherboard));
        }

        if ($ram && $motherboard) {
            $errors = array_merge($errors, $this->checkRamAndMotherboard($ram, $motherboard));
        }

        return $errors;
    }

    protected function checkCpuAndMotherboard(Component $cpu, Component $motherboard): array
    {
        $errors = [];
        
        $cpuSocket = $cpu->specifications['Сокет'] ?? null;
        $motherboardSocket = $motherboard->specifications['Сокет'] ?? null;
        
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

        $ramType = $ram->specifications['Тип памяти'] ?? null;
        // Название характеристики "Тип поддерживаемой памяти" у материнок - правильное, оставляем.
        $motherboardRamType = $motherboard->specifications['Тип поддерживаемой памяти'] ?? null;
        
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
            if ($component->relationLoaded('category') && $component->category->slug === $categorySlug) {
                return $component;
            }
        }
        return null;
    }
}