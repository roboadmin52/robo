<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldOption extends Model
{
    use HasFactory;

    protected $fillable = ['form_field_id', 'label', 'value'];

    public function field()
    {
        return $this->belongsTo(FormField::class, 'form_field_id');
    }
}
