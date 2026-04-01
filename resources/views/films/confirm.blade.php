@extends('layouts.app')

@section('content')
    <div style="text-align: center; padding: 40px;">
        <h1 style="color: #27ae60;">Succès ! ✔️</h1>
        <p style="font-size: 1.2rem;">Merci pour votre recommandation.</p>
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border-left: 5px solid #27ae60; display: inline-block; margin: 20px 0;">
            Le film <strong>"{{ $film }}"</strong> a bien été ajouté à nos suggestions.
        </div>
        <br><br>
        <a href="/films" class="btn">Retourner au catalogue</a>
    </div>
@endsection