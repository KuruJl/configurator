<?php

namespace App\Services;

use App\Models\Component;

class CompatibilityService
{
    /**
     * Главный метод, который проверяет совместимость всей сборки.
     * Он будет принимать массив компонентов и возвращать массив ошибок.
     *
     * @param array $components
     * @return array
     */
    public function checkAssembly(array $components): array
    {
        $errors = [];

        // Выделяем из сборки процессор и материнскую плату
        $cpu = $this->findComponentByCategory($components, 'processory');
        $motherboard = $this->findComponentByCategory($components, 'materinskie-platy');
        $ram = $this->findComponentByCategory($components, 'operativnaia-pamiat'); // <-- Находим RAM

        // Если в сборке есть и процессор, и материнская плата, проверяем их
        if ($cpu && $motherboard) {
            $socketErrors = $this->checkCpuAndMotherboard($cpu, $motherboard);
            // array_merge "склеивает" массивы. Добавляем ошибки сокета к общему списку.    
            $errors = array_merge($errors, $socketErrors);
        }

        if ($ram && $motherboard) {
            $errors = array_merge($errors, $this->checkRamAndMotherboard($ram, $motherboard));
        }

        return $errors;
    }

    /**
     * Проверяет совместимость сокета процессора и материнской платы.
     *
     * @param Component $cpu
     * @param Component $motherboard
     * @return array
     */
    protected function checkCpuAndMotherboard(Component $cpu, Component $motherboard): array
    {
        $errors = [];

        // Получаем сокеты из JSON-поля specifications
        // ->specifications['Сокет'] - это удобный синтаксис Laravel для доступа к JSON
        $cpuSocket = $cpu->specifications['Сокет'] ?? null;
        $motherboardSocket = $motherboard->specifications['Сокет'] ?? null;
        
        // Проверяем, что сокеты вообще указаны
        if (!$cpuSocket || !$motherboardSocket) {
            $errors[] = "Не удалось определить сокет для процессора или материнской платы.";
            return $errors;
        }

        // Главная проверка: сравниваем сокеты
        if ($cpuSocket !== $motherboardSocket) {
            $errors[] = "Несовместимость: сокет процессора ({$cpuSocket}) не совпадает с сокетом материнской платы ({$motherboardSocket}).";
        }

        return $errors;
    }

    protected function checkRamAndMotherboard(Component $ram, Component $motherboard): array
    {
        $errors = [];

        // Ищем характеристику "Тип памяти"
        $ramType = $ram->specifications['Тип памяти'] ?? null;
        $motherboardRamType = $motherboard->specifications['Тип поддерживаемой памяти'] ?? null;
        
        if (!$ramType || !$motherboardRamType) {
            $errors[] = "Не удалось определить тип памяти для RAM или материнской платы.";
            return $errors;
        }

        // Материнская плата может поддерживать несколько типов (хотя редко),
        // поэтому проверяем, содержится ли тип RAM в строке поддерживаемых типов.
        // str_contains - проверяет, есть ли подстрока в строке.
        if (!str_contains($motherboardRamType, $ramType)) {
            $errors[] = "Несовместимость: тип оперативной памяти ({$ramType}) не поддерживается материнской платой (поддерживает: {$motherboardRamType}).";
        }

        return $errors;
    }

    /**
     * Вспомогательный метод для поиска компонента по slug категории в массиве.
     *
     * @param array $components
     * @param string $categorySlug
     * @return Component|null
     */
    protected function findComponentByCategory(array $components, string $categorySlug): ?Component
    {
        foreach ($components as $component) {
            // Убедимся, что у компонента загружена категория
            if ($component->relationLoaded('category') && $component->category->slug === $categorySlug) {
                return $component;
            }
        }
        return null;
    }
}