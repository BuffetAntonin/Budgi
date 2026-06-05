@extends('layouts.app')

@section('title', 'Prévisions - Budgie')

@section('content')
<div class="container">
    <h1 class="page-title">Simulateur d'Avenir Financier</h1>

    <form method="GET" action="<?php echo route('simulation'); ?>">
        <div class="control-bar">
            <div class="control-group">
                <label class="control-label">Projeter ma situation au :</label>
                <input type="month" name="target_date" value="{{ $targetDateStr ?? '' }}">
            </div>
            <button type="submit" class="btn-simulate">Calculer la simulation</button>
        </div>
    </form>

    <div class="summary-box">
        <div class="summary-label">Patrimoine Total Estimé au <?php echo date('t/m/Y', strtotime(($targetDateStr ?? date('Y-m')) . '-01')); ?></div>
        <div class="summary-amount"><?php echo number_format($totalFuture, 2, ',', ' '); ?> €</div>
        
        <?php 
            $sign = ($delta >= 0) ? '+' : ''; 
            $deltaColor = ($delta >= 0) ? '#007AFF' : '#E63946';
        ?>
        <div class="summary-delta" style="color: <?php echo $deltaColor; ?>;">
            <?php echo $sign; ?> <?php echo number_format($delta, 2, ',', ' '); ?> € par rapport à aujourd'hui
        </div>
    </div>

    <div class="projection-list">

        <?php foreach($accounts as $account): ?>
            <?php 
                $isPositive = ($account->future_balance >= $account->balance);
                $cardClass = $isPositive ? 'positive' : 'negative is-debt';
            ?>
            <div class="proj-card <?php echo $cardClass; ?>">
                <div class="acc-info">
                    <span class="acc-name"><?php echo $account->short_name; ?></span>
                    <span class="acc-type">Compte (Taux <?php echo $account->interest_rate; ?>%)</span>
                </div>
                <div class="comparison">
                    <div class="value-block">
                        <span class="val-label">Aujourd'hui</span>
                        <span class="val-amount"><?php echo number_format($account->balance, 2, ',', ' '); ?> €</span>
                    </div>
                    <div class="arrow">➝</div>
                    <div class="value-block">
                        <span class="val-label">Dans le futur</span>
                        <span class="future-val"><?php echo number_format($account->future_balance, 2, ',', ' '); ?> €</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>
@endsection