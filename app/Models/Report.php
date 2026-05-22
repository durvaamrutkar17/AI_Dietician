<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Report extends Model {
    protected $fillable = ['patient_name', 'report_type', 'file_path', 'details'];
    protected $casts = ['details' => 'array'];
}