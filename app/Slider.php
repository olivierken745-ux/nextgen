<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Slider extends Model
{
    use HasTranslations;

    public $translatable = ['heading', 'topheading', 'buttonname', 'des', 'short_description', 'moredesc'];

    protected $fillable = [
        'heading', 'des', 'price', 'offer_price', 'product_id', 'status', 'image', 'category_id', 'child', 'grand_id', 'topheading', 'buttonname', 'buttonlink', 'button_status', 'short_description', 'short_description_color', 'call_support_status', 'call_title', 'call_title_color', 'call_no', 'call_no_color'
    ];

    public function category()
    {
        return $this->belongsTo('App\Category', 'category_id', 'id');
    }

    public function subcategory()
    {
        return $this->belongsTo('App\Subcategory', 'child', 'id');
    }

    public function childcategory()
    {
        return $this->belongsTo('App\Grandcategory', 'grand_id', 'id');
    }

    public function products()
    {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

}