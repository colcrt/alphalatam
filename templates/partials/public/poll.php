<?php
/**
 * Encuesta / reto conectado a los endpoints reales.
 *
 * Espera:
 *  array      $poll        ['pregunta','opciones'=>[['texto','votos']],'total_votos']
 *  string     $pollId      identificador único (memoria por navegador)
 *  string     $pollLabel   etiqueta superior ("Encuesta", "Reto de la comunidad")
 *  string     $pollEndpoint ruta del endpoint
 *  int|null   $pollCorrect índice correcto (solo reto)
 *  ?string    $pollCta     texto del CTA
 *  ?string    $pollClass   clases extra
 */
if (empty($poll['pregunta']) || empty($poll['opciones'])) {
    return;
}

$pollId = $pollId ?? 'poll';
$pollLabel = $pollLabel ?? 'Encuesta';
$pollEndpoint = $pollEndpoint ?? url('/encuesta/votar');
$pollCorrect = $pollCorrect ?? null;
if ($pollCorrect !== null && (int) $pollCorrect < 0) {
    $pollCorrect = null;
}
$pollCta = $pollCta ?? 'Vota y descubre el resultado →';
$pollClass = $pollClass ?? '';
?>
<div class="trivia <?= esc($pollClass) ?>" data-poll data-poll-id="<?= esc($pollId) ?>"
     data-endpoint="<?= esc($pollEndpoint) ?>" data-token="<?= esc(csrf_token()) ?>"
     data-mode="<?= $pollCorrect === null ? 'encuesta' : 'reto' ?>"
     data-correct="<?= $pollCorrect === null ? '' : (int) $pollCorrect ?>">
  <span class="ad-label"><?= esc($pollLabel) ?></span>
  <div class="trivia-in">
    <p class="trivia-q"><?= esc($poll['pregunta']) ?></p>
    <div class="trivia-opts">
      <?php foreach ($poll['opciones'] as $indice => $opcion): ?>
        <button type="button" data-opt data-index="<?= (int) $indice ?>"><?= esc($opcion['texto']) ?></button>
      <?php endforeach; ?>
    </div>
    <p class="trivia-cta" data-poll-note><?= esc($pollCta) ?></p>
  </div>
</div>
