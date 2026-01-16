<?php

namespace App\Models;

use Dcat\Admin\Traits\HasDateTimeFormatter;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasDateTimeFormatter;

    protected $table = 'members';

    protected $fillable = [];

    protected $guarded = [];

    protected $casts = [];

    protected $primaryKey = 'id';

    public $timestamps = true;

    public $incrementing = true;
    /**
     * The name of the "created at" column.
     *
     * @var string|null
     */
    const CREATED_AT = 'created_at';

    /**
     * The name of the "updated at" column.
     *
     * @var string|null
     */
    const UPDATED_AT = 'updated_at';
}
