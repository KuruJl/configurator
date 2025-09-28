// resources/js/Components/Modal.jsx
import React from 'react';

export default function Modal({ isOpen, onClose, title, children }) {
    // Если isOpen равно false, компонент ничего не рендерит (исчезает)
    if (!isOpen) {
        return null;
    }

    return (
        
        <div 
            className="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50"
            onClick={onClose} // Позволяет закрыть окно кликом на фон
        >
            
            <div 
                className="w-full max-w-7xl bg-gray-800 text-white rounded-lg shadow-2xl flex flex-col max-h-[80vh]"
                onClick={e => e.stopPropagation()} // Останавливает "всплытие" клика, чтобы окно не закрылось при клике на него самого
            >
                {/* --- 3. Шапка окна --- */}
                <div className="flex justify-between items-center p-4 border-b border-gray-700">
                    <h3 className="text-2xl font-dela">{title}</h3>
                    <button 
                        onClick={onClose} 
                        className="text-gray-400 hover:text-white text-3xl"
                    >
                        &times; {/* Это символ крестика "×" */}
                    </button>
                </div>
                

                

                    <div className="p-6 max-w-7xl overflow-y-auto">
                        {children} 
                    </div>
               
                
                
            </div>
        </div>
    );
}