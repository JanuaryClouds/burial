<?php

namespace App\Models;

use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['question', 'answer'];

    /** @param Builder<Faq> $query */
    #[Scope]
    protected function inDisplayOrder(Builder $query): void
    {
        $query->orderBy('created_at')->orderBy('id');
    }
}
