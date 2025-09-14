<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'dns_link',
        'image_url', // Не забываем добавить
        'interactive_image_path', // И это тоже
        'category_id',
        'manufacturer_id',
        'specifications',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        // Эта строка автоматически превращает JSON из БД в массив PHP и обратно
        'specifications' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class);
    }
    
    public function assemblies()
    {
        // Связь "многие ко многим" с таблицей сборок
        return $this->belongsToMany(Assembly::class, 'assembly_component');
    }
}