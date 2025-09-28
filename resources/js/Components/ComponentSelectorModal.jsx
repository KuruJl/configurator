import React, { useState, useEffect } from 'react';
import axios from 'axios';
import Modal from '@/Components/Modal'; // Твой базовый компонент Modal
import ProductCard from '@/Components/ProductCard'; // Твоя карточка товара

export default function ComponentSelectorModal({ isOpen, onClose, categoryInfo, onComponentSelect }) {
    const [components, setComponents] = useState([]);
    const [isLoading, setIsLoading] = useState(false);
    const [availableFilters, setAvailableFilters] = useState({ manufacturers: [] });
    const [activeFilters, setActiveFilters] = useState({ manufacturers: [] });

    // 1. Загрузка доступных фильтров при открытии
    useEffect(() => {
        if (isOpen && categoryInfo) {
            axios.get(`/api/filters/${categoryInfo.categorySlug}`)
                .then(response => {
                    setAvailableFilters(response.data);
                });
        }
    }, [isOpen, categoryInfo]);

    // 2. Загрузка списка товаров при открытии или изменении фильтров
    useEffect(() => {
        if (isOpen && categoryInfo) {
            setIsLoading(true);
            const params = {
                category: categoryInfo.categorySlug,
                manufacturers: activeFilters.manufacturers,
            };
            axios.get(`/api/components`, { params })
                .then(response => {
                    // Убедись, что на бэкенде используется .paginate()
                    setComponents(response.data);
                })
                .finally(() => setIsLoading(false));
        }
    }, [isOpen, categoryInfo, activeFilters]);

    // 3. Функция для изменения фильтра по производителю
    const handleManufacturerFilterChange = (manufacturerId) => {
        setActiveFilters(prev => {
            const manufacturers = prev.manufacturers.includes(manufacturerId)
                ? prev.manufacturers.filter(id => id !== manufacturerId)
                : [...prev.manufacturers, manufacturerId];
            return { ...prev, manufacturers };
        });
    };

    return (
        <Modal
            isOpen={isOpen}
            onClose={onClose}
            title={`Выберите ${categoryInfo?.displayName || 'компонент'}`}
        >
            <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
                <aside className="col-span-1 border-r border-gray-700 pr-6 max-h-[60vh] overflow-y-auto">
                    <h3 className="font-bold mb-2 text-lg">Производитель</h3>
                    <div className="space-y-2">
                        {availableFilters.manufacturers.map(m => (
                            <label key={m.id} className="flex items-center space-x-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    className="rounded bg-gray-600 border-gray-500 text-sky-500 focus:ring-sky-500"
                                    checked={activeFilters.manufacturers.includes(m.id)}
                                    onChange={() => handleManufacturerFilterChange(m.id)}
                                />
                                <span>{m.name}</span>
                            </label>
                        ))}
                    </div>
                </aside>

                <main className="col-span-3 max-h-[60vh] overflow-y-auto">
                    {isLoading ? <p>Загрузка...</p> : (
                        <div className="grid grid-cols-2 lg:grid-cols-3 gap-4">
                            {components.map(component => (
                                <ProductCard
                                    key={component.id}
                                    component={component}
                                    onSelect={onComponentSelect}
                                />
                            ))}
                        </div>
                    )}
                </main>
            </div>
        </Modal>
    );
}