<?php

namespace App\Models\Person;

use Database\Factories\Person\DocumentTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('people_documents_types')]
#[Fillable(['name', 'system'])]
#[UseFactory(DocumentTypeFactory::class)]

class DocumentType extends Model
{
    use HasFactory;
}
