import React from 'react';

export default function ProductCard({ component, onSelect }) {
    return (
        <div 
            className="border border-gray-700 rounded-lg p-4 flex flex-col text-sm hover:border-gray-500 transition cursor-pointer"
            onClick={() => onSelect(component)}
        >
            {/* Картинка (пока заглушка) */}
            <div className="w-full h-32 bg-gray-700 rounded-md mb-4"></div>
            
            <p className="font-bold mb-2 flex-grow">{component.name}</p>
            
            <div className="flex justify-between items-center mt-auto">
                <span className="text-lg font-bold">{component.price} ₽</span>
                <button className="text-xs bg-sky-600 px-3 py-1 rounded-md hover:bg-sky-500">
                    Добавить
                </button>
            </div>
        </div>
    );
}