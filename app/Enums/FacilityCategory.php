<?php

namespace App\Enums;

enum FacilityCategory: string
{
    case Laboratorium = 'laboratorium';
    case Perpustakaan = 'perpustakaan';
    case RuangKelas = 'ruang_kelas';
    case Olahraga = 'olahraga';
    case Umum = 'umum';
}
