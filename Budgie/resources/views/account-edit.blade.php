@extends('layouts.app')

@section('title', 'Modifier Compte - Budgie')

@section('content')

    <div style="max-width: 600px; margin: 40px auto; padding: 0 20px;">
        <div style="background: white; border-radius: 12px; box-shadow: 0 2px 16px rgba(0,0,0,0.08); padding: 44px 48px;">
            <h1 style="font-size: 1.4rem; font-weight: 800; color: #1a1a1a; margin-bottom: 24px;">Modifier le compte</h1>

            @if ($errors->any())
                <div style="background: #ffebee; border: 1px solid #ef9a9a; color: #c62828; border-radius: 6px; padding: 10px 14px; margin-bottom: 16px; font-size: 0.88rem;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('account.update', $account->id) }}">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 22px;">
                    <label style="display: block; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; color: #444; margin-bottom: 7px; text-transform: uppercase;">Nom court</label>
                    <input type="text" name="short_name" value="{{ old('short_name', $account->short_name) }}" required style="width: 100%; padding: 11px 14px; border: 1.5px solid #e0e0e0; border-radius: 8px; background: #f6f7f9; font-size: 0.93rem; font-family: 'Nunito', sans-serif; color: #333; outline: none;">
                </div>

                <div style="margin-bottom: 22px;">
                    <label style="display: block; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; color: #444; margin-bottom: 7px; text-transform: uppercase;">Description</label>
                    <textarea name="description" style="width: 100%; padding: 11px 14px; border: 1.5px solid #e0e0e0; border-radius: 8px; background: #f6f7f9; font-size: 0.93rem; font-family: 'Nunito', sans-serif; color: #333; outline: none; resize: vertical; min-height: 90px;">{{ old('description', $account->description) }}</textarea>
                </div>

                <div style="display: flex; gap: 16px; margin-bottom: 22px;">
                    <div style="flex: 1;">
                        <label style="display: block; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; color: #444; margin-bottom: 7px; text-transform: uppercase;">Taux rémunération</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="number" name="interest_rate" value="{{ old('interest_rate', $account->interest_rate) }}" step="0.01" min="0" max="100" required style="width: 100%; padding: 11px 14px; padding-right: 36px; border: 1.5px solid #e0e0e0; border-radius: 8px; background: #f6f7f9; font-size: 0.93rem; font-family: 'Nunito', sans-serif; color: #333; outline: none;">
                            <span style="position: absolute; right: 12px; color: #aaa; font-size: 0.9rem; pointer-events: none;">%</span>
                        </div>
                    </div>
                    <div style="flex: 1;">
                        <label style="display: block; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; color: #444; margin-bottom: 7px; text-transform: uppercase;">Taux imposition</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="number" name="tax_rate" value="{{ old('tax_rate', $account->tax_rate) }}" step="0.01" min="0" max="100" required style="width: 100%; padding: 11px 14px; padding-right: 36px; border: 1.5px solid #e0e0e0; border-radius: 8px; background: #f6f7f9; font-size: 0.93rem; font-family: 'Nunito', sans-serif; color: #333; outline: none;">
                            <span style="position: absolute; right: 12px; color: #aaa; font-size: 0.9rem; pointer-events: none;">%</span>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px;">
                    <a href="{{ route('account.show', $account->id) }}" style="text-decoration: none;">
                        <button type="button" style="padding: 11px 24px; border: 1.5px solid #d0d0d0; background: #fff; border-radius: 8px; font-size: 0.93rem; font-weight: 600; font-family: 'Nunito', sans-serif; color: #444; cursor: pointer; transition: background 0.2s, border-color 0.2s;">Annuler</button>
                    </a>
                    <button type="submit" style="padding: 11px 24px; background: #1a73e8; color: #fff; border: none; border-radius: 8px; font-size: 0.93rem; font-weight: 700; font-family: 'Nunito', sans-serif; cursor: pointer; transition: background 0.2s;">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

@endsection
