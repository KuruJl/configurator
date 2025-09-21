import React, { useState } from 'react'; // <-- Убедись, что useState импортирован


import motherboardPlaceholderUrl from '@/Components/DeskPlaceholders/MotherboardPlaceholder.svg';
import cpuPlaceholderUrl from '@/Components/DeskPlaceholders/CpuPlaceholder.svg';
import culerPlaceholderUrl from '@/Components/DeskPlaceholders/CulerPlaceholder.svg';
import gpuPlaceholderUrl from '@/Components/DeskPlaceholders/GpuPlaceholder.svg';
import hddPlaceholderUrl from '@/Components/DeskPlaceholders/HddPlaceholder.svg';
import m2PlaceholderUrl from '@/Components/DeskPlaceholders/M2Placeholder.svg';
import plusIconUrl from '@/Components/DeskPlaceholders/PlusPlaceholder.svg'; // Предполагаю, что "PlusPlaceholder" это иконка плюса
import psuPlaceholderUrl from '@/Components/DeskPlaceholders/PsuPlaceholder.svg';
import ramPlaceholderUrl from '@/Components/DeskPlaceholders/RamPlaceholder.svg';
import ssdPlaceholderUrl from '@/Components/DeskPlaceholders/SsdPlaceholder.svg';
import korpusImage from '@/images/korpus.png';



export default function Main() {
    const [assembly, setAssembly] = useState({
        motherboard: null,
        cpu: null,
        gpu: null,
        ram: null,
      });
      
    return (
    
        <main className='min-h-screen bg-[#8C0605] font-sans text-white'>
          
            <header className="w-full flex items-center justify-between px-16 py-8">
                <a href="/" className="font-dela text-4xl [text-shadow:_-1px_-1px_0_#000,_1px_-1px_0_#000,_-1px_1px_0_#000,_1px_1px_0_#000]">
                    WPlace
                </a>

                <nav className="flex items-center space-x-12 text-2xl">
                    <a href="/" className="hover:text-gray-300 transition-colors">Главная</a>
                    <a href="#" className="hover:text-gray-300 transition-colors">Конфигуратор</a>
                    <a href="#" className="hover:text-gray-300 transition-colors">Личный кабинет</a>
                </nav>
            </header>

            <div className="grid grid-cols-3 gap-12  px-16 mt-8">
                
                <div className="col-span-2 bg-white/60 p-8 rounded-2xl flex flex-col items-center">
                    
                    <div className="w-96 h-64 bg-black rounded-lg flex items-center justify-center text-6xl font-bold">
                        Монитор
                    </div>
                    
                    <div className="flex w-full justify-center gap-8 mt-40">
                        <div className="w-72 h-48 bg-black rounded-lg flex items-center justify-center text-4xl font-bold">Клавиатура</div>
                        <div className="w-72 h-48 bg-black rounded-lg flex items-center justify-center text-4xl font-bold">Мышка</div>
                        <div className="w-72 h-48 bg-black rounded-lg flex items-center justify-center text-4xl font-bold">Наушники</div>
                    </div>

                </div>

                <aside className="col-span-1 bg-[#380000]/60 p-8 rounded-2xl">
                    <h2 className="font-dela text-3xl text-center mb-4">Системный блок</h2>

                    {/* --- ШАГ 1: КОНТЕЙНЕР-"ЯКОРЬ" --- */}
                    {/* 'relative' - делает этот блок точкой отсчета. */}
                    {/* 'mx-auto w-full max-w-sm' - стилизует сам контейнер, чтобы он был по центру колонки. */}
                    <div className="relative mx-auto w-full max-w-sm">
                        
                        {/* Фоновое изображение корпуса. Оно задает размер контейнера. */}
                        <img src={korpusImage} alt="korpus" className='w-full h-auto'/>

                        {/* --- ШАГ 2: ПОЗИЦИОНИРОВАНИЕ КОНТУРА --- */}
                        {/* 'absolute' - позиционируем относительно контейнера выше. */}
                        {/* top, left, width, height - подбираются вручную для идеального совпадения. */}
                        <div className="absolute top-[12%] left-[18%] w-[65%] h-[70%]">
                            {
                                !assembly.motherboard && (
                                    <img src={motherboardPlaceholderUrl} className="w-full h-full opacity-50" />
                                )
                            }
                            {
                                assembly.motherboard && (
                                    <img 
                                        src={assembly.motherboard.interactive_image_path} 
                                        className="w-full h-full object-contain"
                                    />
                                )
                            }
                        </div>

                        {/* --- ТАКЖЕ ПОЗИЦИОНИРУЕМ ВСЕ ОСТАЛЬНЫЕ ЭЛЕМЕНТЫ --- */}
                        {/* Пример для кнопки */}
                        {
                            !assembly.motherboard && (
                                <button
                                    className="absolute top-[10%] left-[10%] w-8 h-8"
                                    title="Выбрать материнскую плату"
                                >
                                    <img src={plusIconUrl} className="w-full h-full" />
                                </button>
                            )
                        }
                        
                    </div> {/* --- КОНЕЦ КОНТЕЙНЕРА-"ЯКОРЯ" --- */}
                </aside>
            </div>
        </main>
    );
}