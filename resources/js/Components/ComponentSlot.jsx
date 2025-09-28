import React from 'react';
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
            <div className={`absolute ${imagePosition}`}>
                {!selectedItem && (
                    <img src={placeholderUrl} alt={`Контур для ${displayName}`} className="w-full h-full opacity-50 transition-opacity duration-300" />
                )}
                {selectedItem && (
                    <img
                        src={selectedItem.interactive_image_path || placeholderUrl}
                        alt={selectedItem.name}
                        className="w-full h-full object-contain transition-opacity duration-300"
                    />
                )}
            </div>
            {!selectedItem && (
                <button
                    onClick={() => onAddClick({ categorySlug, displayName })}
                    className={`absolute ${buttonPosition}`}
                    title={`Выбрать ${displayName}`}
                    aria-label={`Выбрать ${displayName}`}
                >
                    <img src={plusIconUrl} className="w-full h-full hover:scale-110 transition-transform" />
                </button>
            )}
        </>
    );
}