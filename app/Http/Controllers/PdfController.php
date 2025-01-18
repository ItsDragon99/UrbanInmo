<?php

namespace App\Http\Controllers;

use App\Models\RealEstate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PdfController extends Controller
{
    public function __invoke(RealEstate $realEstate): Response
    {
        $realEstate->load(['address', 'photos']);

        $qr = Http::timeout(5)->get('https://api.qrserver.com/v1/create-qr-code/', [
            'size' => '120x120',
            'data' => route('rental.show', $realEstate),
        ]);

        return Pdf::loadView('rentals.generate-rental-pdf', [
            'rental' => $realEstate,
            'base64Image' => $qr->successful() ? 'data:image/png;base64,'.base64_encode($qr->body()) : null,
        ])->download(Str::slug($realEstate->title).'.pdf');
    }
}
