<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read \App\Models\DocType|null $doc_type
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document query()
 * @mixin \Eloquent
 */
#[Fillable(['name', 'doc_type_id', 'created_by', 'project_id'])]
class Document extends Model
{
    public function docType()
    {
        return $this->belongsTo(DocType::class, 'doc_type_id', 'id');
    }
}
