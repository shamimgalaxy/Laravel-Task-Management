<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Candidate extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'mobile', 'password'];

    
    public static function newCandidate(Request $request)
    {
        
        $candidate = new self();

        $candidate->name   = $request->name;
        $candidate->email  = $request->email;
        $candidate->mobile = $request->mobile;
         

     
        $password = $request->password ?: $request->mobile;
        $candidate->password = Hash::make($password);

        $candidate->save();

        return $candidate;
    }
}