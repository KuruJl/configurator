// resources/js/Pages/Index.jsx
import React, { useState } from 'react';
import ComponentSlot from '@/Components/ComponentSlot';

// Импорты плейсхолдеров
import motherboardPlaceholderUrl from '@/Components/DeskPlaceholders/MotherboardPlaceholder.svg';
import cpuPlaceholderUrl from '@/Components/DeskPlaceholders/CpuPlaceholder.svg';
import coolerPlaceholderUrl from '@/Components/DeskPlaceholders/CulerPlaceholder.svg';
import gpuPlaceholderUrl from '@/Components/DeskPlaceholders/GpuPlaceholder.svg';
import hddPlaceholderUrl from '@/Components/DeskPlaceholders/HddPlaceholder.svg';
import m2PlaceholderUrl from '@/Components/DeskPlaceholders/M2Placeholder.svg';
import psuPlaceholderUrl from '@/Components/DeskPlaceholders/PsuPlaceholder.svg';
import ramPlaceholderUrl from '@/Components/DeskPlaceholders/RamPlaceholder.svg';
import ssdPlaceholderUrl from '@/Components/DeskPlaceholders/SsdPlaceholder.svg';
import korpusImage from '@/images/korpus.png';

// --- КОНФИГУРАЦИЯ СЛОТОВ ---
const componentSlots = [
    {
        categorySlug: 'materinskie-platy',
        displayName: 'Материнская плата',
        placeholderUrl: motherboardPlaceholderUrl,
        imagePosition: 'top-[18%] left-[13%] w-[40%] h-[45%]',
        buttonPosition: 'top-[16%] left-[11%] w-5 h-5',
    },
    {
        categorySlug: 'kulery-dlia-processora',
        displayName: 'Кулер',
        placeholderUrl: coolerPlaceholderUrl,
        imagePosition: 'top-[23%] left-[25%] w-[15%] h-[20%]',
        buttonPosition: 'top-[21%] left-[22%] w-5 h-5',
    },
    {
        categorySlug: 'processory',
        displayName: 'Процессор',
        placeholderUrl: cpuPlaceholderUrl,
        imagePosition: 'top-[28%] left-[27%] w-[7%] h-[12%]',
        buttonPosition: 'top-[28%] left-[32%] w-5 h-5',
    },
    {
        categorySlug: 'operativnaia-pamiat',
        displayName: 'Оперативная память',
        placeholderUrl: ramPlaceholderUrl,
        imagePosition: 'top-[23%] left-[40%] w-[12%] h-[20%]',
        buttonPosition: 'top-[20%] left-[46%] w-5 h-5',
    },
    {
        categorySlug: 'videokarty',
        displayName: 'Видеокарта',
        placeholderUrl: gpuPlaceholderUrl,
        imagePosition: 'top-[40%] left-[15%] w-[36%] h-[20%]',
        buttonPosition: 'top-[44%] left-[13%] w-5 h-5',
    },
    {
        categorySlug: 'm2-ssd-nakopiteli',
        displayName: 'M.2 SSD',
        placeholderUrl: m2PlaceholderUrl,
        imagePosition: 'top-[46%] left-[22%] w-[15%] h-[20%]',
        buttonPosition: 'top-[56%] left-[19%] w-5 h-5',
    },
    {
        categorySlug: 'bloki-pitaniia',
        displayName: 'Блок питания',
        placeholderUrl: psuPlaceholderUrl,
        imagePosition: 'top-[61%] left-[14%] w-[30%] h-[30%]',
        buttonPosition: 'top-[64%] left-[41%] w-5 h-5',
    },
    {
        categorySlug: 'zhestkie-diski', // Примерный slug для HDD
        displayName: 'Жесткий диск',
        placeholderUrl: hddPlaceholderUrl,
        imagePosition: 'top-[35%] left-[63%] w-[22%] h-[25%]',
        buttonPosition: 'top-[47%] left-[82%] w-5 h-5',
    },
    {
        categorySlug: 'sata-ssd-nakopiteli',
        displayName: 'SATA SSD',
        placeholderUrl: ssdPlaceholderUrl,
        imagePosition: 'top-[28%] left-[67%] w-[15%] h-[20%]',
        buttonPosition: 'top-[30%] left-[79%] w-5 h-5',
    },
];

export default function Index() {
    const [assembly, setAssembly] = useState({
        'materinskie-platy': null,
        'processory': null,
        'operativnaia-pamiat': null,
        'videokarty': null,
        'kulery-dlia-processora': null,
        'm2-ssd-nakopiteli': null,
        'bloki-pitaniia': null,
        'zhestkie-diski': null,
        'sata-ssd-nakopiteli': null,
    });

    const handlePlaceholderClick = (categorySlug) => {
        alert(`Открываем выбор для категории: ${categorySlug}`);
        // Здесь будет твоя логика открытия модального окна и запроса к API
    };
      
    return (
        <main className='min-h-screen bg-[#8C0605] font-sans text-white'>
            <header className="w-full flex items-center font-dela justify-between px-16 py-8">
                <a href="/" className="font-dela text-4xl [text-shadow:_-1px_-1px_0_#000,_1px_-1px_0_#000,_-1px_1px_0_#000,_1px_1px_0_#000]">
                    WPlace
                </a>

                <nav className="flex items-center space-x-12 text-2xl">
                    <a href="/" className="hover:text-gray-300 transition-colors">Главная</a>
                    <a href="#" className="hover:text-gray-300 transition-colors">Конфигуратор</a>
                    <a href="#" className="hover:text-gray-300 transition-colors">Личный кабинет</a>
                </nav>
            </header>

            <div className="grid grid-cols-3 gap-12 px-16 mt-8">
                
                <div className="col-span-2 bg-white/60 p-8 rounded-2xl flex flex-col items-center">
                    <div className="w-96 h-64 bg-black rounded-lg flex items-center justify-center text-6xl font-dela">
                        Монитор
                    </div>
                    
                    <div className="flex w-full justify-center gap-8 mt-40 font-dela">
                        <div className="w-72 h-48 bg-black rounded-lg flex items-center justify-center text-4xl ">Клавиатура</div>
                        <div className="w-72 h-48 bg-black rounded-lg flex items-center justify-center text-4xl ">Мышка</div>
                        <div className="w-72 h-48 bg-black rounded-lg flex items-center justify-center text-4xl ">Наушники</div>
                    </div>
                </div>

                <aside className="col-span-1 bg-[#380000]/60 p-8 rounded-2xl">
                    <h2 className="font-dela text-3xl text-center mb-4">Системный блок</h2>

                    <div className="relative mx-auto w-full max-w-sm">
                        <img src={korpusImage} alt="Схема корпуса ПК" className='w-full h-auto'/>

                        {/* Рендерим все слоты в цикле */}
                        {componentSlots.map((slot) => (
                            <ComponentSlot
                                key={slot.categorySlug}
                                categorySlug={slot.categorySlug}
                                displayName={slot.displayName}
                                selectedItem={assembly[slot.categorySlug]}
                                placeholderUrl={slot.placeholderUrl}
                                imagePosition={slot.imagePosition}
                                buttonPosition={slot.buttonPosition}
                                onAddClick={handlePlaceholderClick}
                            />
                        ))}
                    </div> 
                </aside>
            </div>
        </main>
    );
}