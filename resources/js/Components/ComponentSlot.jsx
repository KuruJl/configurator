// resources/js/Components/ComponentSlot.jsx
import React from 'react';

// Иконку плюса лучше импортировать здесь, чтобы компонент был самодостаточным
import plusIconUrl from '@/Components/DeskPlaceholders/PlusPlaceholder.svg';

export default function ComponentSlot({ 
    categorySlug,
    displayName, 
    selectedItem, 
    placeholderUrl, 
    imagePosition, 
    buttonPosition, 
    onAddClick 
}) {
    return (
        <>
            {/* Слот для отображения плейсхолдера или картинки товара */}
            <div className={`absolute ${imagePosition}`}>
                {
                    !selectedItem && (
                        <img src={placeholderUrl} alt={`Контур для ${displayName}`} className="w-full h-full opacity-50 transition-opacity duration-300" />
                    )
                }
                {
                    selectedItem && (
                        <img 
                            src={selectedItem.interactive_image_path || placeholderUrl} // Показываем плейсхолдер, если нет "золотой" картинки
                            alt={selectedItem.name} 
                            className="w-full h-full object-contain transition-opacity duration-300"
                        />
                    )
                }
            </div>

            {/* Кнопка "плюсик", которая показывается, только если товар не выбран */}
            {
                !selectedItem && (
                    <button
                        onClick={() => onAddClick(categorySlug)}
                        className={`absolute ${buttonPosition}`}
                        title={`Выбрать ${displayName}`}
                        aria-label={`Выбрать ${displayName}`}
                    >
                        <img src={plusIconUrl} className="w-full h-full hover:scale-110 transition-transform" />
                    </button>
                )
            }
        </>
    );
}